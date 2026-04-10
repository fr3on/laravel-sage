<?php

use Fr3on\Sage\SageStats;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

it('records hits and misses when enabled', function () {
    Config::set('sage.pulse', true);
    
    Cache::shouldReceive('increment')->with('sage:stats:hits')->once();
    Cache::shouldReceive('increment')->with('sage:stats:misses')->once();

    SageStats::recordHit();
    SageStats::recordMiss();
});

it('does not record when disabled', function () {
    Config::set('sage.pulse', false);
    
    Cache::shouldReceive('increment')->never();

    SageStats::recordHit();
    SageStats::recordMiss();
});

it('can retrieve hits and misses', function () {
    Cache::shouldReceive('get')->with('sage:stats:hits', 0)->andReturn(10);
    Cache::shouldReceive('get')->with('sage:stats:misses', 0)->andReturn(5);

    expect(SageStats::getHits())->toBe(10);
    expect(SageStats::getMisses())->toBe(5);
});
