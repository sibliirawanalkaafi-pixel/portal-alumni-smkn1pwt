<?php

namespace App\Http\Controllers\Portal;

use App\Enums\ApprovalStatus;
use App\Enums\ProfileVisibility;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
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

        return view('portal.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'seoChecklist' => $seoChecklist,
        ]);
    }
}
