<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait ClearsSiteCache
{
    public static function bootClearsSiteCache(): void
    {
        static::saved(fn () => static::clearSiteCache());
        static::deleted(fn () => static::clearSiteCache());
    }

    public static function clearSiteCache(): void
    {
        Cache::forget('site.home');
        Cache::forget('site.sitemap');
    }
}
