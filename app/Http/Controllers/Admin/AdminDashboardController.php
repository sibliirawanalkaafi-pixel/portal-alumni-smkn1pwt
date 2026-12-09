<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Enums\CareerStatus;
use App\Enums\LifecycleStatus;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\GraduationRecord;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use App\Models\StudentProfile;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $careerCounts = StudentProfile::where('lifecycle_status', LifecycleStatus::Graduated)
            ->selectRaw('career_status, COUNT(*) as total')
            ->groupBy('career_status')
            ->pluck('total', 'career_status');

        $tracerStats = [
            'working' => (int) ($careerCounts[CareerStatus::Working->value] ?? 0),
            'studying' => (int) ($careerCounts[CareerStatus::Studying->value] ?? 0),
            'entrepreneur' => (int) ($careerCounts[CareerStatus::Entrepreneur->value] ?? 0),
            'seeking' => (int) ($careerCounts[CareerStatus::Seeking->value] ?? 0),
            'unspecified' => (int) ($careerCounts[CareerStatus::Unspecified->value] ?? 0),
        ];

        return view('admin.dashboard', [
            'activeStudentsCount' => StudentProfile::where('lifecycle_status', LifecycleStatus::Active)->count(),
            'graduatedCount' => StudentProfile::where('lifecycle_status', LifecycleStatus::Graduated)->count(),
            'graduationRecordsCount' => GraduationRecord::count(),
            'lockedRecordsCount' => GraduationRecord::whereNotNull('locked_at')->count(),
            'majorsCount' => Major::count(),
            'tracerStats' => $tracerStats,
            'approvedWorksCount' => PortfolioItem::where('approval_status', ApprovalStatus::Approved)->count(),
            'verifiedCertificatesCount' => Certificate::where('verification_status', VerificationStatus::Verified)->count(),
            'publishedAnnouncementsCount' => SchoolAnnouncement::published()->count(),
            'announcements' => SchoolAnnouncement::published()->limit(3)->get(),
            'recentAuditLogs' => AuditLog::with('actor')->latest('created_at')->limit(8)->get(),
        ]);
    }
}
