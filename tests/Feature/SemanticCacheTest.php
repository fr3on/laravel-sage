<?php

use Fr3on\Sage\Drivers\CacheDriver;
use Fr3on\Sage\Embedder\AiSdkEmbedder;
use Fr3on\Sage\Middleware\SemanticCache;
use Fr3on\Sage\SageStats;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    // Reset stats explicitly because Cache::flush() works on the active store,
    // but stats uses Cache facade which might persist lightly in array driver between tests.
    Cache::flush();
});

test('middleware skips cache on high turn counts', function () {
    $middleware = new SemanticCache;

    // Mock AgentRequest hitting turn 5 (skip_after_turns is 4 default)
    $request = new class
    {
        public function turnCount()
        {
            return 5;
        }

        public function prompt()
        {
            return 'Hello';
        }
    };

    $response = clone $request;

    $result = $middleware->handle($request, function ($req) use ($response) {
        return $response;
    });

    // Should return exactly the next closure result and NOT increment stats
    expect($result)->toBe($response);
    expect(SageStats::getHits())->toBe(0);
});

test('middleware returns cached response on driver hit', function () {
    $middleware = new SemanticCache;

    $request = new class
    {
        public function turnCount()
        {
            return 1;
        }

        public function prompt()
        {
            return 'How do I reset my password?';
        }
    };

    $mockDriver = Mockery::mock(CacheDriver::class);
    $mockDriver->shouldReceive('find')->once()->andReturn('Go to settings -> Security -> Reset.');
    App::instance(CacheDriver::class, $mockDriver);

    $mockEmbedder = Mockery::mock(AiSdkEmbedder::class);
    $mockEmbedder->shouldReceive('generate')->once()->andReturn(array_fill(0, 1536, 0.01));
    App::instance(AiSdkEmbedder::class, $mockEmbedder);
    config()->set('sage.pulse', true); // enable stat recording

    $result = $middleware->handle($request, function () {
        return 'LLM Called'; // Should not be reached
    });

    expect($result)->toBe('Go to settings -> Security -> Reset.');
    expect(SageStats::getHits())->toBe(1);
    expect(SageStats::getMisses())->toBe(0);
});

test('middleware stores new response on cache miss', function () {
    $middleware = new SemanticCache;

    $request = new class
    {
        public function turnCount()
        {
            return 1;
        }

        public function prompt()
        {
            return 'I forgot my login';
        }
    };

    $mockDriver = Mockery::mock(CacheDriver::class);
    $mockDriver->shouldReceive('find')->once()->andReturn(null);
    $mockDriver->shouldReceive('store')->once()->with(
        'I forgot my login',
        Mockery::type('array'),
        'Here is how you recover it...',
        86400
    );
    App::instance(CacheDriver::class, $mockDriver);

    $mockEmbedder = Mockery::mock(AiSdkEmbedder::class);
    $mockEmbedder->shouldReceive('generate')->once()->andReturn(array_fill(0, 1536, 0.01));
    App::instance(AiSdkEmbedder::class, $mockEmbedder);
    config()->set('sage.pulse', true);

    $result = $middleware->handle($request, function () {
        return 'Here is how you recover it...';
    });

    expect($result)->toBe('Here is how you recover it...');
    expect(SageStats::getHits())->toBe(0);
    expect(SageStats::getMisses())->toBe(1);
});
