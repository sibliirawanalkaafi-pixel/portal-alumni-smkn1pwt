<?php

namespace App\Http\Controllers\Teacher;

use App\Actions\Seo\RecalculateSeoIndexabilityAction;
use App\Enums\ApprovalStatus;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherReviewController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();
        $majorIds = $teacher->assignedMajors()->pluck('majors.id');

        $portfolioCounts = PortfolioItem::whereHas('studentProfile', fn ($q) => $q->whereIn('major_id', $majorIds))
            ->selectRaw('approval_status, COUNT(*) as total')
            ->groupBy('approval_status')
            ->pluck('total', 'approval_status');

        $pendingCertificatesCount = Certificate::whereHas('studentProfile', fn ($q) => $q->whereIn('major_id', $majorIds))
            ->where('verification_status', VerificationStatus::Pending->value)
            ->count();

        $metrics = [
            'pending_portfolios' => (int) ($portfolioCounts[ApprovalStatus::Submitted->value] ?? 0),
            'revision_portfolios' => (int) ($portfolioCounts[ApprovalStatus::RevisionNeeded->value] ?? 0),
            'approved_portfolios' => (int) ($portfolioCounts[ApprovalStatus::Approved->value] ?? 0),
            'pending_certificates' => $pendingCertificatesCount,
        ];

        $statusFilter = $request->string('status')->trim()->value();
        $search = $request->string('q')->trim()->value();

        $portfolioQuery = PortfolioItem::with(['studentProfile.user', 'studentProfile.major', 'skills'])
            ->whereHas('studentProfile', fn ($q) => $q->whereIn('major_id', $majorIds));

        if ($statusFilter && ($approvalStatus = ApprovalStatus::tryFrom($statusFilter))) {
            $portfolioQuery->where('approval_status', $approvalStatus->value);
        }

        if ($search !== '') {
            $portfolioQuery->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('studentProfile.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $portfolios = $portfolioQuery
            ->orderByRaw("CASE WHEN approval_status = 'submitted' THEN 0 ELSE 1 END")
            ->latest('updated_at')
            ->get();

        $certificateQuery = Certificate::with(['studentProfile.user', 'studentProfile.major'])
            ->whereHas('studentProfile', fn ($q) => $q->whereIn('major_id', $majorIds));

        if ($statusFilter && ($verificationStatus = VerificationStatus::tryFrom($statusFilter))) {
            $certificateQuery->where('verification_status', $verificationStatus->value);
        }

        if ($search !== '') {
            $certificateQuery->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('issuer_name', 'like', "%{$search}%")
                    ->orWhereHas('studentProfile.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $certificates = $certificateQuery
            ->orderByRaw("CASE WHEN verification_status = 'pending' THEN 0 ELSE 1 END")
            ->latest('updated_at')
            ->get();

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'majors' => $teacher->assignedMajors,
            'portfolios' => $portfolios,
            'certificates' => $certificates,
            'metrics' => $metrics,
            'announcements' => SchoolAnnouncement::published()->limit(3)->get(),
        ]);
    }

    public function showPortfolio(PortfolioItem $portfolio): View
    {
        Gate::authorize('review', $portfolio);

        $portfolio->load(['studentProfile.user', 'studentProfile.major', 'skills']);

        return view('teacher.portfolio-review', [
            'portfolio' => $portfolio,
        ]);
    }

    public function decidePortfolio(
        Request $request,
        PortfolioItem $portfolio,
        RecalculateSeoIndexabilityAction $recalculateSeo
    ): RedirectResponse {
        Gate::authorize('review', $portfolio);

        $validated = $request->validate([
            'decision' => ['required', Rule::in([
                ApprovalStatus::Approved->value,
                ApprovalStatus::RevisionNeeded->value,
                ApprovalStatus::Rejected->value,
            ])],
            'teacher_endorsement_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $status = ApprovalStatus::from($validated['decision']);
        $portfolio->load(['studentProfile', 'skills']);

        $portfolio->update([
            'approval_status' => $status,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'teacher_endorsement_note' => $validated['teacher_endorsement_note'] ?? $portfolio->teacher_endorsement_note,
        ]);

        if ($status === ApprovalStatus::Approved) {
            foreach ($portfolio->skills as $skill) {
                $portfolio->studentProfile->skills()->syncWithoutDetaching([
                    $skill->id => ['is_verified' => true],
                ]);
            }
        }

        $recalculateSeo->execute($portfolio->studentProfile);

        AuditLog::record($request->user()->id, 'teacher.portfolio_reviewed', PortfolioItem::class, $portfolio->id, [
            'decision' => $status->value,
        ]);

        return redirect()->route('teacher.dashboard')
            ->with('status', "Review karya '{$portfolio->title}' berhasil disimpan.");
    }

    public function verifyCertificate(
        Request $request,
        Certificate $certificate,
        RecalculateSeoIndexabilityAction $recalculateSeo
    ): RedirectResponse {
        Gate::authorize('verify', $certificate);

        $validated = $request->validate([
            'decision' => ['required', Rule::in([
                VerificationStatus::Verified->value,
                VerificationStatus::Rejected->value,
            ])],
        ]);

        $status = VerificationStatus::from($validated['decision']);
        $certificate->update([
            'verification_status' => $status,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        $recalculateSeo->execute($certificate->studentProfile);

        AuditLog::record($request->user()->id, 'teacher.certificate_verified', Certificate::class, $certificate->id, [
            'decision' => $status->value,
        ]);

        return redirect()->route('teacher.dashboard')
            ->with('status', "Status sertifikat '{$certificate->title}' berhasil diperbarui.");
    }

    public function downloadCertificate(Certificate $certificate): StreamedResponse
    {
        Gate::authorize('viewDocument', $certificate);

        abort_unless($certificate->document_path && Storage::disk('private')->exists($certificate->document_path), 404);

        return Storage::disk('private')->response($certificate->document_path);
    }
}
