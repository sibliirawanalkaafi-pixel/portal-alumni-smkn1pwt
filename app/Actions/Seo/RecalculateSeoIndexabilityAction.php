<?php

namespace App\Actions\Seo;

use App\Enums\ApprovalStatus;
use App\Enums\ProfileVisibility;
use App\Enums\VerificationStatus;
use App\Models\StudentProfile;
use App\Support\SitemapCache;

class RecalculateSeoIndexabilityAction
{
    public function execute(StudentProfile $profile): bool
    {
        $profile->loadMissing(['portfolioItems', 'certificates']);

        $isPublic = $profile->visibility === ProfileVisibility::Public;
        $hasGuardianConsent = (bool) $profile->consent_by_guardian;
        $hasSufficientBio = $profile->bioWordCount() >= 100;

        $approvedVisibleItems = $profile->portfolioItems->filter(
            fn ($item) => $item->approval_status === ApprovalStatus::Approved
                && ! $item->is_hidden_by_owner
        );

        $hasQualityPortfolio = $approvedVisibleItems->contains(
            fn ($item) => $item->combinedNarrativeWordCount() >= 120
        );

        $hasTeacherEndorsement = $approvedVisibleItems->contains(
            fn ($item) => trim((string) $item->teacher_endorsement_note) !== ''
        );

        $hasVerifiedCertificate = $profile->certificates->contains(
            fn ($cert) => $cert->verification_status === VerificationStatus::Verified
        );

        $indexable = $isPublic
            && $hasGuardianConsent
            && $hasSufficientBio
            && $hasQualityPortfolio
            && ($hasTeacherEndorsement || $hasVerifiedCertificate);

        if ($profile->seo_indexable !== $indexable) {
            $profile->forceFill(['seo_indexable' => $indexable])->save();
        }

        SitemapCache::invalidate();

        return $indexable;
    }
}
