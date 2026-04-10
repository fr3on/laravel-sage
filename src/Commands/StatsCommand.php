<?php

namespace Fr3on\Sage\Commands;

use Illuminate\Console\Command;
use Fr3on\Sage\SageStats;

class StatsCommand extends Command
{
    protected $signature = 'sage:stats';
    protected $description = 'Display semantic cache hit/miss statistics';

    public function handle()
    {
        $hits = SageStats::getHits();
        $misses = SageStats::getMisses();
        $total = $hits + $misses;
        $rate = $total > 0 ? round(($hits / $total) * 100, 2) : 0;

        $this->info("Laravel Sage Cache stats");
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Requests', $total],
                ['Cache Hits', "<info>{$hits}</info>"],
                ['Cache Misses', "<comment>{$misses}</comment>"],
                ['Hit Rate', "{$rate}%"],
            ]
        );
    }
}
