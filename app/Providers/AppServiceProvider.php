<?php

namespace App\Providers;

use App\Models\Certificate;
use App\Models\GraduationRecord;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use App\Models\StudentProfile;
use App\Observers\CertificateObserver;
use App\Observers\GraduationRecordObserver;
use App\Observers\PortfolioItemObserver;
use App\Observers\SchoolAnnouncementObserver;
use App\Observers\StudentProfileObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        PortfolioItem::observe(PortfolioItemObserver::class);
        Certificate::observe(CertificateObserver::class);
        StudentProfile::observe(StudentProfileObserver::class);
        GraduationRecord::observe(GraduationRecordObserver::class);
        SchoolAnnouncement::observe(SchoolAnnouncementObserver::class);
    }
}
