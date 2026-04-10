<?php

namespace Fr3on\Sage\Commands;

use Illuminate\Console\Command;
use Fr3on\Sage\Middleware\SemanticCache;
use Illuminate\Support\Facades\App;

class WarmCommand extends Command
{
    protected $signature = 'sage:warm {prompts*} {--response=Pre-warmed response}';
    protected $description = 'Pre-populate the semantic cache with common prompts';

    public function handle()
    {
        $prompts = $this->argument('prompts');
        $fixedResponse = $this->option('response');
        
        $this->info("Warming Sage cache with " . count($prompts) . " prompts...");

        $middleware = new SemanticCache();

        foreach ($prompts as $prompt) {
            $this->comment(" - Warming: {$prompt}");
            
            // We simulate at the middleware level to ensure embedding and storage logic is fired
            // We bypass the actual LLM call by providing a fixed response in the next closure
            $middleware->handle($prompt, function() use ($fixedResponse) {
                return $fixedResponse;
            });
        }

        $this->info("Cache warming complete.");
    }
}
