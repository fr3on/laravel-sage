<?php

namespace Fr3on\Sage\Middleware;

use Closure;
use Fr3on\Sage\Drivers\CacheDriver;
use Fr3on\Sage\Embedder\AiSdkEmbedder;
use Fr3on\Sage\SageStats;
use Illuminate\Support\Facades\App;

class SemanticCache
{
    protected float $threshold;
    protected int $ttl;
    
    public function __construct(?float $threshold = null, ?int $ttl = null)
    {
        $this->threshold = $threshold ?? config('sage.threshold', 0.92);
        $this->ttl = $ttl ?? config('sage.ttl', 86400);
    }

    /**
     * Handle an incoming Agent Request.
     * 
     * @param mixed $request  The incoming LLM prompt or agent request
     * @param Closure $next   The next middleware or agent execution
     * @return mixed          The generated LLM response
     */
    public function handle(mixed $request, Closure $next): mixed
    {
        // For demonstration, deriving prompt from request object.
        $prompt = method_exists($request, 'prompt') ? $request->prompt() : (string) $request;
        
        $driver = App::make(CacheDriver::class);
        $embedder = App::make(AiSdkEmbedder::class);

        // Block excluded agents
        $agentClass = is_object($request) ? get_class($request) : null;
        if ($agentClass && in_array($agentClass, config('sage.exclude_agents', []))) {
            return $next($request);
        }

        // Limit caching to short conversational turns
        $skipTurns = config('sage.skip_after_turns', 4);
        $turnCount = method_exists($request, 'turnCount') ? $request->turnCount() : 1;

        if ($turnCount > $skipTurns) {
            return $next($request);
        }

        // Generate embedding mathematically evaluating semantic meaning
        $embedding = $embedder->generate($prompt);

        // Find semantic or exact hits
        $cachedResponse = $driver->find($prompt, $embedding, $this->threshold);

        if ($cachedResponse !== null) {
            SageStats::recordHit();
            return $cachedResponse;
        }

        SageStats::recordMiss();

        // Let the SDK hit the actual LLM API costfully
        $response = $next($request);

        // Extract string response dynamically independent of SDK specifics
        $responsePayload = method_exists($response, 'content') ? $response->content() : (string) $response;

        // Store back in database
        $driver->store($prompt, $embedding, $responsePayload, $this->ttl);

        return $response;
    }
}
