<?php

namespace App\Http\Controllers\Public;

use App\Actions\Graduation\GenerateSklQrSvgAction;
use App\Enums\GraduationStatus;
use App\Http\Controllers\Controller;
use App\Models\GraduationRecord;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GraduationGateController extends Controller
{
    public function show(Request $request): View
    {
        $record = null;
        if ($request->session()->has('verified_graduation_record_id')) {
            $record = GraduationRecord::with(['studentProfile.user', 'studentProfile.major'])
                ->find($request->session()->get('verified_graduation_record_id'));
        }

        return view('public.cek-kelulusan', [
            'verifiedRecord' => $record,
        ]);
    }

    public function check(Request $request): RedirectResponse|Response
    {
        $throttleKey = 'cek-kelulusan:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->view('public.cek-kelulusan', [
                'verifiedRecord' => null,
                'throttleMessage' => "Terlalu banyak percobaan gagal. Silakan coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        $validated = $request->validate([
            'nisn' => ['required', 'digits:10'],
            'pin' => ['required', 'digits:6'],
            'birth_date' => ['required', 'date'],
        ]);

        $user = User::where('nisn', $validated['nisn'])->with('studentProfile.graduationRecord')->first();
        $profile = $user?->studentProfile;
        $record = $profile?->graduationRecord;

        $validCredentials = $profile !== null
            && $record !== null
            && $profile->birth_date !== null
            && $profile->birth_date->format('Y-m-d') === $validated['birth_date']
            && $record->access_pin_hash !== null
            && Hash::check($validated['pin'], $record->access_pin_hash);

        if (! $validCredentials) {
            RateLimiter::hit($throttleKey, 900);

            return back()
                ->withInput($request->only('nisn', 'birth_date'))
                ->withErrors(['nisn' => 'Kombinasi NISN, PIN 6-digit, dan tanggal lahir tidak valid.']);
        }

        if (! $record->isPublished()) {
            return back()
                ->withInput($request->only('nisn', 'birth_date'))
                ->withErrors(['nisn' => 'Pengumuman kelulusan belum dibuka sesuai jadwal resmi sekolah.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->put('verified_graduation_record_id', $record->id);

        return redirect()->route('cek-kelulusan.show')
            ->with('status', 'Verifikasi identitas berhasil.');
    }

    public function downloadSkl(Request $request, GenerateSklQrSvgAction $qrAction): Response
    {
        $recordId = $request->session()->get('verified_graduation_record_id');

        if (! $recordId && $request->user()?->studentProfile?->graduationRecord) {
            $recordId = $request->user()->studentProfile->graduationRecord->id;
        }

        if (! $recordId) {
            abort(403, 'Silakan verifikasi identitas di halaman Cek Kelulusan terlebih dahulu.');
        }

        $record = GraduationRecord::with(['studentProfile.user', 'studentProfile.major'])->findOrFail($recordId);

        if (! $record->isPublished() || $record->graduation_status !== GraduationStatus::Passed) {
            abort(403, 'SKL hanya tersedia bagi siswa lulus setelah jadwal pengumuman resmi.');
        }

        $verifyUrl = route('verify.show', $record->verification_code);
        $qrSvg = $qrAction->execute($verifyUrl, 130);

        $signatureBase64 = Storage::disk('private')->exists('school/signature.png')
            ? 'data:image/png;base64,'.base64_encode(Storage::disk('private')->get('school/signature.png'))
            : null;
        $stampBase64 = Storage::disk('private')->exists('school/stamp.png')
            ? 'data:image/png;base64,'.base64_encode(Storage::disk('private')->get('school/stamp.png'))
            : null;

        $pdf = Pdf::loadView('pdf.skl', [
            'record' => $record,
            'profile' => $record->studentProfile,
            'student' => $record->studentProfile->user,
            'major' => $record->studentProfile->major,
            'verifyUrl' => $verifyUrl,
            'qrSvgBase64' => 'data:image/svg+xml;base64,'.base64_encode($qrSvg),
            'signatureBase64' => $signatureBase64,
            'stampBase64' => $stampBase64,
        ])->setPaper('a4', 'portrait');

        if ($request->boolean('download')) {
            return $pdf->download("SKL-{$record->verification_code}.pdf");
        }

        return $pdf->stream("SKL-{$record->verification_code}.pdf");
    }
}
