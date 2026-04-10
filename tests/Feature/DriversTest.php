<?php

use Fr3on\Sage\Drivers\DatabaseDriver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

it('finds an exact match in DatabaseDriver', function () {
    $driver = new DatabaseDriver();
    $prompt = 'Hello world';
    $hash = md5($prompt);

    DB::shouldReceive('table')->with('sage_cache')->andReturnSelf();
    DB::shouldReceive('where')->with('prompt_hash', $hash)->andReturnSelf();
    DB::shouldReceive('where')->with(Mockery::any())->andReturnSelf();
    DB::shouldReceive('first')->andReturn((object)[
        'response_payload' => 'Cached Hello'
    ]);

    $result = $driver->find($prompt, [0.1, 0.2], 0.95);

    expect($result)->toBe('Cached Hello');
});

it('stores content in DatabaseDriver', function () {
    $driver = new DatabaseDriver();
    
    DB::shouldReceive('table')->with('sage_cache')->andReturnSelf();
    DB::shouldReceive('insert')->once()->andReturn(true);

    $driver->store('New Prompt', [0.1, 0.2], 'Response', 3600);
});
