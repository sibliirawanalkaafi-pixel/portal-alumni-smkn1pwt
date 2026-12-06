<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LifecycleStatus;
use App\Http\Controllers\Controller;
use App\Models\GraduationRecord;
use App\Models\Major;
use App\Models\StudentProfile;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'activeStudentsCount' => StudentProfile::where('lifecycle_status', LifecycleStatus::Active)->count(),
            'graduatedCount' => StudentProfile::where('lifecycle_status', LifecycleStatus::Graduated)->count(),
            'graduationRecordsCount' => GraduationRecord::count(),
            'lockedRecordsCount' => GraduationRecord::whereNotNull('locked_at')->count(),
            'majorsCount' => Major::count(),
        ]);
    }
}
