<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Graduation\LockGraduationBatchAction;
use App\Enums\GraduationStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\GraduationRecord;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminGraduationController extends Controller
{
    public function index(): View
    {
        $records = GraduationRecord::with(['studentProfile.user', 'studentProfile.major'])
            ->latest('graduation_year')
            ->latest('id')
            ->get();

        $eligibleStudents = StudentProfile::with(['user', 'major'])
            ->whereDoesntHave('graduationRecord')
            ->orderByDesc('cohort_year')
            ->get();

        return view('admin.graduations.index', [
            'records' => $records,
            'eligibleStudents' => $eligibleStudents,
            'statuses' => GraduationStatus::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_profile_id' => ['required', 'integer', 'exists:student_profiles,id'],
            'graduation_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'skl_number' => ['nullable', 'string', 'max:120'],
            'graduation_status' => ['required', Rule::enum(GraduationStatus::class)],
            'predicate' => ['nullable', 'string', 'max:100'],
            'published_at' => ['nullable', 'date'],
            'plain_pin' => ['nullable', 'digits:6'],
        ]);

        $plainPin = $validated['plain_pin'] ?? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $record = GraduationRecord::updateOrCreate(
            ['student_profile_id' => $validated['student_profile_id']],
            [
                'graduation_year' => $validated['graduation_year'],
                'skl_number' => $validated['skl_number'] ?: null,
                'graduation_status' => $validated['graduation_status'],
                'predicate' => $validated['predicate'] ?? null,
                'published_at' => $validated['published_at'] ?? null,
                'access_pin_hash' => Hash::make($plainPin),
                'verification_code' => (string) Str::ulid(),
            ]
        );

        AuditLog::record($request->user()->id, 'admin.graduation_saved', GraduationRecord::class, $record->id);

        return redirect()->route('admin.graduations.index')
            ->with('status', "Data kelulusan disimpan. PIN akses sementara: {$plainPin}");
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:3072'],
        ]);

        $file = $request->file('csv_file');
        $storedPath = 'imports/graduation-'.now()->format('YmdHis').'-'.Str::random(6).'.csv';
        Storage::disk('private')->put($storedPath, file_get_contents($file->getRealPath()));

        $handle = fopen(Storage::disk('private')->path($storedPath), 'r');
        $imported = 0;

        if ($handle !== false) {
            $header = fgetcsv($handle);
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 4) {
                    continue;
                }
                [$nisn, $year, $sklNumber, $status] = $row;
                $predicate = $row[4] ?? null;
                $publishedAt = $row[5] ?? null;

                $user = User::where('nisn', trim((string) $nisn))->first();
                if (! $user || ! $user->studentProfile) {
                    continue;
                }

                $existing = GraduationRecord::where('student_profile_id', $user->studentProfile->id)->first();
                if ($existing && $existing->isLocked()) {
                    continue;
                }

                GraduationRecord::updateOrCreate(
                    ['student_profile_id' => $user->studentProfile->id],
                    [
                        'graduation_year' => (int) $year,
                        'skl_number' => trim((string) $sklNumber) ?: null,
                        'graduation_status' => GraduationStatus::tryFrom(trim((string) $status)) ?? GraduationStatus::Passed,
                        'predicate' => $predicate ? trim((string) $predicate) : null,
                        'published_at' => $publishedAt ? trim((string) $publishedAt) : null,
                        'access_pin_hash' => $existing?->access_pin_hash ?? Hash::make('123456'),
                        'verification_code' => $existing?->verification_code ?? (string) Str::ulid(),
                    ]
                );
                $imported++;
            }
            fclose($handle);
        }

        AuditLog::record($request->user()->id, 'admin.graduation_csv_imported', GraduationRecord::class, null, [
            'imported' => $imported,
            'file' => $storedPath,
        ]);

        return redirect()->route('admin.graduations.index')
            ->with('status', "Impor CSV selesai: {$imported} data kelulusan diproses.");
    }

    public function lockBatch(Request $request, LockGraduationBatchAction $lockAction): RedirectResponse
    {
        $validated = $request->validate([
            'graduation_year' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $issuedPins = $lockAction->execute($request->user(), (int) $validated['graduation_year']);

        return redirect()->route('admin.graduations.index')
            ->with('status', 'Penguncian batch kelulusan selesai: '.count($issuedPins).' siswa dikunci permanen.')
            ->with('issued_pins', $issuedPins);
    }

    public function uploadSchoolAssets(Request $request): RedirectResponse
    {
        $request->validate([
            'signature' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'stamp' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        if ($request->hasFile('signature')) {
            Storage::disk('private')->put('school/signature.png', file_get_contents($request->file('signature')->getRealPath()));
        }

        if ($request->hasFile('stamp')) {
            Storage::disk('private')->put('school/stamp.png', file_get_contents($request->file('stamp')->getRealPath()));
        }

        return redirect()->route('admin.graduations.index')
            ->with('status', 'Aset tanda tangan & stempel sekolah disimpan di storage privat.');
    }
}
