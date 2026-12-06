<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Seo\RecalculateSeoIndexabilityAction;
use App\Enums\CertificateIssuerType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->studentProfile()
            ->with('certificates')
            ->firstOrFail();

        return view('portal.certificates.index', [
            'profile' => $profile,
            'certificates' => $profile->certificates()->latest()->get(),
            'issuerTypes' => CertificateIssuerType::cases(),
        ]);
    }

    public function store(Request $request, RecalculateSeoIndexabilityAction $recalculateSeo): RedirectResponse
    {
        Gate::authorize('create', Certificate::class);

        $user = $request->user();
        $profile = $user->studentProfile()->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'issuer_name' => ['required', 'string', 'max:191'],
            'issuer_type' => ['required', Rule::enum(CertificateIssuerType::class)],
            'credential_number' => ['nullable', 'string', 'max:120'],
            'issued_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:issued_at'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
            'show_on_public_profile' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('document');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $path = "certificates/{$profile->id}/".Str::uuid().".{$ext}";
        Storage::disk('private')->put($path, file_get_contents($file->getRealPath()));

        $cert = Certificate::create([
            'student_profile_id' => $profile->id,
            'title' => $validated['title'],
            'issuer_name' => $validated['issuer_name'],
            'issuer_type' => $validated['issuer_type'],
            'credential_number' => $validated['credential_number'] ?? null,
            'issued_at' => $validated['issued_at'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'document_path' => $path,
            'verification_status' => VerificationStatus::Pending,
            'is_locked' => false,
            'show_on_public_profile' => $request->boolean('show_on_public_profile', true),
        ]);

        $recalculateSeo->execute($profile);

        AuditLog::record($user->id, 'certificate.uploaded', Certificate::class, $cert->id);

        return redirect()->route('portal.certificates.index')
            ->with('status', 'Sertifikat berhasil diunggah ke brankas privat dan menunggu verifikasi.');
    }

    public function download(Certificate $certificate): StreamedResponse
    {
        Gate::authorize('viewDocument', $certificate);

        abort_unless($certificate->document_path && Storage::disk('private')->exists($certificate->document_path), 404);

        return Storage::disk('private')->response($certificate->document_path);
    }

    public function toggleDisplay(Certificate $certificate): RedirectResponse
    {
        Gate::authorize('toggleDisplay', $certificate);

        $certificate->update([
            'show_on_public_profile' => ! $certificate->show_on_public_profile,
        ]);

        return redirect()->route('portal.certificates.index')
            ->with('status', 'Tampilan publik sertifikat diperbarui.');
    }

    public function destroy(Certificate $certificate, RecalculateSeoIndexabilityAction $recalculateSeo): RedirectResponse
    {
        Gate::authorize('delete', $certificate);

        $profile = $certificate->studentProfile;
        if ($certificate->document_path) {
            Storage::disk('private')->delete($certificate->document_path);
        }
        $certificate->delete();

        $recalculateSeo->execute($profile);

        return redirect()->route('portal.certificates.index')
            ->with('status', 'Sertifikat berhasil dihapus.');
    }
}
