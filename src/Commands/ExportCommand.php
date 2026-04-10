<?php

namespace Fr3on\Sage\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportCommand extends Command
{
    protected $signature = 'sage:export {path=sage-cache-export.json}';
    protected $description = 'Export the semantic cache contents to a JSON file for analysis';

    public function handle()
    {
        $this->info("Exporting Sage cache...");

        // We only export from DB for now as it is the most stable source for analysis
        $data = DB::table('sage_cache')->get();

        if ($data->isEmpty()) {
            $this->warn("No data found in sage_cache table.");
            return;
        }

        $json = $data->toJson(JSON_PRETTY_PRINT);
        
        $fullPath = base_path($this->argument('path'));
        file_put_contents($fullPath, $json);

        $this->info("Successfully exported " . $data->count() . " entries to [{$fullPath}]");
    }
}
