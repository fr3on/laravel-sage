<?php

namespace Fr3on\Sage\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class ClearCommand extends Command
{
    protected $signature = 'sage:clear';
    protected $description = 'Clear all entries from the Sage semantic cache';

    public function handle()
    {
        if (!$this->confirm('Are you sure you want to flush the entire semantic cache?')) {
            return;
        }

        // Clear Database
        DB::table('sage_cache')->truncate();

        // Clear Redis if applicable
        if (config('sage.driver') === 'redis') {
             $keys = Redis::keys('sage:*');
             if ($keys) {
                 Redis::del($keys);
             }
        }

        $this->info("Sage cache cleared successfully.");
    }
}
