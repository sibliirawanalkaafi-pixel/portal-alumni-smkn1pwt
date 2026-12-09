<?php

namespace App\Http\Controllers\Portal;

use App\Enums\ApprovalStatus;
use App\Enums\GraduationStatus;
use App\Enums\ProfileVisibility;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\SchoolAnnouncement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile()
            ->with(['major', 'skills', 'portfolioItems', 'certificates', 'graduationRecord'])
            ->firstOrFail();

        $approvedVisible = $profile->portfolioItems->filter(
            fn ($item) => $item->approval_status === ApprovalStatus::Approved && ! $item->is_hidden_by_owner
        );

        $seoChecklist = [
            'public_visibility' => $profile->visibility === ProfileVisibility::Public,
            'guardian_consent' => (bool) $profile->consent_by_guardian,
            'bio_words' => $profile->bioWordCount(),
            'bio_ok' => $profile->bioWordCount() >= 100,
            'quality_work_ok' => $approvedVisible->contains(fn ($item) => $item->combinedNarrativeWordCount() >= 120),
            'endorsement_or_cert_ok' => $approvedVisible->contains(fn ($item) => trim((string) $item->teacher_endorsement_note) !== '')
                || $profile->certificates->contains(fn ($cert) => $cert->verification_status === VerificationStatus::Verified),
        ];

        $workStats = [
            'total' => $profile->portfolioItems->count(),
            'approved' => $profile->portfolioItems->where('approval_status', ApprovalStatus::Approved)->count(),
            'submitted' => $profile->portfolioItems->where('approval_status', ApprovalStatus::Submitted)->count(),
            'revision_needed' => $profile->portfolioItems->where('approval_status', ApprovalStatus::RevisionNeeded)->count(),
            'draft' => $profile->portfolioItems->where('approval_status', ApprovalStatus::Draft)->count(),
        ];

        $certStats = [
            'total' => $profile->certificates->count(),
            'verified' => $profile->certificates->where('verification_status', VerificationStatus::Verified)->count(),
            'pending' => $profile->certificates->where('verification_status', VerificationStatus::Pending)->count(),
        ];

        $record = $profile->graduationRecord;
        $isPublished = $record !== null && $record->isPublished();

        $graduationSummary = [
            'has_record' => $record !== null,
            'is_published' => $isPublished,
            'graduation_year' => $record?->graduation_year,
            'published_at' => $record?->published_at,
            'status_label' => $isPublished ? $record->graduation_status->label() : null,
            'can_download_skl' => $isPublished && $record->graduation_status === GraduationStatus::Passed,
        ];

        $recentWorks = $profile->portfolioItems
            ->sortByDesc('updated_at')
            ->take(3)
            ->values();

        $announcements = SchoolAnnouncement::published()->limit(3)->get();

        return view('portal.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'seoChecklist' => $seoChecklist,
            'workStats' => $workStats,
            'certStats' => $certStats,
            'graduationSummary' => $graduationSummary,
            'recentWorks' => $recentWorks,
            'announcements' => $announcements,
        ]);
    }
}
