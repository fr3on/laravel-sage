<?php

namespace Fr3on\Sage;

use Illuminate\Support\Facades\Cache;

/**
 * Basic hit/miss recorder for Pulse card integration.
 */
class SageStats
{
    public static function recordHit(): void
    {
        if (config('sage.pulse')) {
            Cache::increment('sage:stats:hits');
        }
    }

    public static function recordMiss(): void
    {
        if (config('sage.pulse')) {
            Cache::increment('sage:stats:misses');
        }
    }

    public static function getHits(): int
    {
        return (int) Cache::get('sage:stats:hits', 0);
    }

    public static function getMisses(): int
    {
        return (int) Cache::get('sage:stats:misses', 0);
    }
}
