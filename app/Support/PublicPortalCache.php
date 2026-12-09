<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PublicPortalCache
{
    public const HOME_KEY = 'public.home.payload';

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public static function rememberHome(callable $callback): mixed
    {
        return Cache::remember(self::HOME_KEY, now()->addMinutes(10), $callback);
    }

    public static function invalidate(): void
    {
        Cache::forget(self::HOME_KEY);
    }
}
