<?php

namespace App\Observers;

use App\Models\SchoolAnnouncement;
use App\Support\SitemapCache;

class SchoolAnnouncementObserver
{
    public function saved(SchoolAnnouncement $announcement): void
    {
        SitemapCache::invalidate();
    }

    public function deleted(SchoolAnnouncement $announcement): void
    {
        SitemapCache::invalidate();
    }
}
