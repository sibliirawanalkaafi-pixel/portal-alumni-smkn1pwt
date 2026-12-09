<?php

namespace App\Actions\Graduation;

use App\Actions\Seo\RecalculateSeoIndexabilityAction;
use App\Enums\ApprovalStatus;
use App\Enums\GraduationStatus;
use App\Enums\LifecycleStatus;
use App\Enums\VerificationStatus;
use App\Models\AuditLog;
use App\Models\GraduationRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LockGraduationBatchAction
{
    public function __construct(
        private readonly RecalculateSeoIndexabilityAction $recalculateSeo
    ) {}

    /**
     * Locks all unlocked "passed" graduation records for a given year (or specific IDs).
     *
     * @param  array<int>|null  $recordIds
     * @return array<int, array{name: string, nisn: ?string, skl_number: ?string, pin: ?string}>
     */
    public function execute(User $admin, int $graduationYear, ?array $recordIds = null): array
    {
        $query = GraduationRecord::with(['studentProfile.user', 'studentProfile.major'])
            ->where('graduation_year', $graduationYear)
            ->where('graduation_status', GraduationStatus::Passed)
            ->whereNull('locked_at');

        if ($recordIds !== null && $recordIds !== []) {
            $query->whereIn('id', $recordIds);
        }

        $records = $query->get();
        $issuedPins = [];

        DB::transaction(function () use ($records, $admin, &$issuedPins): void {
            foreach ($records as $record) {
                $profile = $record->studentProfile;
                $student = $profile->user;

                $plainPin = null;
                $pinHash = $record->access_pin_hash;
                if (! $pinHash) {
                    $plainPin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                    $pinHash = Hash::make($plainPin);
                }

                $verificationCode = $record->verification_code ?: (string) Str::ulid();

                // Lock approved portfolio items & verified certificates
                $profile->portfolioItems()
                    ->where('approval_status', ApprovalStatus::Approved)
                    ->where('is_locked', false)
                    ->update(['is_locked' => true]);

                $profile->certificates()
                    ->where('verification_status', VerificationStatus::Verified)
                    ->where('is_locked', false)
                    ->update(['is_locked' => true]);

                $approvedWorks = $profile->portfolioItems()
                    ->where('approval_status', ApprovalStatus::Approved)
                    ->get(['id', 'title', 'category'])
                    ->toArray();

                $verifiedCerts = $profile->certificates()
                    ->where('verification_status', VerificationStatus::Verified)
                    ->get(['id', 'title', 'issuer_name', 'credential_number'])
                    ->toArray();

                $snapshot = [
                    'student_name' => $student->name,
                    'major_code' => $profile->major->code,
                    'major_name' => $profile->major->name,
                    'graduation_year' => $record->graduation_year,
                    'skl_number' => $record->skl_number,
                    'graduation_status' => $record->graduation_status->value,
                    'predicate' => $record->predicate,
                    'approved_portfolios' => $approvedWorks,
                    'verified_certificates' => $verifiedCerts,
                    'locked_at' => now()->toIso8601String(),
                ];
                $snapshot['sha256'] = hash(
                    'sha256',
                    json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: ''
                );

                $record->update([
                    'access_pin_hash' => $pinHash,
                    'verification_code' => $verificationCode,
                    'immutable_snapshot' => $snapshot,
                    'locked_at' => now(),
                    'locked_by' => $admin->id,
                ]);

                $profile->update([
                    'lifecycle_status' => LifecycleStatus::Graduated,
                    'current_grade' => 'ALUMNI',
                ]);

                $this->recalculateSeo->execute($profile->fresh());

                AuditLog::record($admin->id, 'graduation.record_locked', GraduationRecord::class, $record->id, [
                    'graduation_year' => $record->graduation_year,
                    'verification_code' => $verificationCode,
                    'sha256' => $snapshot['sha256'],
                ]);

                $issuedPins[] = [
                    'name' => $student->name,
                    'nisn' => $student->nisn,
                    'skl_number' => $record->skl_number,
                    'pin' => $plainPin,
                ];
            }
        });

        return $issuedPins;
    }
}
