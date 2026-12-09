<?php

namespace App\Http\Controllers\Public;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\GraduationRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HrdVerifyController extends Controller
{
    public function lookupForm(): View
    {
        return view('verify.lookup');
    }

    public function lookupSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'verification_code' => ['required', 'string', 'max:40'],
        ]);

        $code = strtoupper(trim($validated['verification_code']));

        $record = GraduationRecord::where('verification_code', $code)->first();

        if (! $record || ! $record->isPublished()) {
            return back()
                ->withInput()
                ->withErrors([
                    'verification_code' => 'Kode verifikasi SKL tidak ditemukan atau kelulusan belum dipublikasikan.',
                ]);
        }

        return redirect()->route('verify.show', $record->verification_code);
    }

    public function show(string $verificationCode): View
    {
        $record = GraduationRecord::with([
            'studentProfile.user',
            'studentProfile.major',
            'studentProfile.certificates' => fn ($q) => $q->where('verification_status', VerificationStatus::Verified),
        ])
            ->where('verification_code', $verificationCode)
            ->firstOrFail();

        abort_unless($record->isPublished(), 404);

        $snapshot = $record->immutable_snapshot ?? [];
        $integrityValid = false;
        if (is_array($snapshot) && isset($snapshot['sha256'])) {
            $expectedHash = $snapshot['sha256'];
            $payload = $snapshot;
            unset($payload['sha256']);
            $actualHash = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '');
            $integrityValid = hash_equals($expectedHash, $actualHash);
        }

        // Strict non-PII DTO for HRD verification
        $verification = [
            'student_name' => $record->studentProfile->user->name,
            'major_name' => $record->studentProfile->major->name,
            'major_code' => $record->studentProfile->major->code,
            'graduation_year' => $record->graduation_year,
            'graduation_status' => $record->graduation_status->label(),
            'predicate' => $record->predicate,
            'skl_number' => $record->skl_number,
            'verification_code' => $record->verification_code,
            'locked_at' => $record->locked_at,
            'integrity_valid' => $integrityValid,
            'verified_certificates' => $record->studentProfile->certificates->map(fn ($cert) => [
                'title' => $cert->title,
                'issuer_name' => $cert->issuer_name,
                'issuer_type' => $cert->issuer_type->label(),
                'issued_at' => $cert->issued_at?->format('Y-m-d'),
            ])->values()->all(),
        ];

        return view('verify.show', [
            'verification' => $verification,
        ]);
    }
}
