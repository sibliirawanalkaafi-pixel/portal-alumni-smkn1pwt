<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class SitemapCache
{
    public const CACHE_KEY = 'seo.sitemap.urls.v1';

    public static function invalidate(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
