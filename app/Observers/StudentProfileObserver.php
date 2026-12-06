<?php

namespace App\Observers;

use App\Models\StudentProfile;
use App\Support\SitemapCache;

class StudentProfileObserver
{
    public function saved(StudentProfile $profile): void
    {
        SitemapCache::invalidate();
    }

    public function deleted(StudentProfile $profile): void
    {
        SitemapCache::invalidate();
    }
}
