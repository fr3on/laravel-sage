<?php

namespace Fr3on\Sage\Drivers;

use Illuminate\Support\Facades\Redis;

class RedisDriver implements CacheDriver
{
    /**
     * Look for a semantic hit in the cache using RediSearch VSS.
     */
    public function find(string $prompt, array $embedding, float $threshold): ?string
    {
        $hash = md5($prompt);
        $key = "sage:exact:{$hash}";

        // Exact match check via simple Redis GET
        if ($cached = Redis::get($key)) {
            return $cached;
        }

        // Semantic embedding lookup using RediSearch FT.SEARCH
        // This assumes an index 'sage_idx' exists with a VECTOR field 'embedding'
        $blob = pack('f*', ...$embedding);

        try {
            // Using KNN search for simplicity in the driver
            // Query: *=>[KNN 1 @embedding $blob AS score]
            // We then verify if 1 - score >= threshold (depending on distance metric used, usually COSINE)
            $results = Redis::executeRaw([
                'FT.SEARCH', 'sage_idx',
                '*=>[KNN 1 @embedding $blob AS score]',
                'PARAMS', '2', 'blob', $blob,
                'DIALECT', '2',
                'RETURN', '2', 'response_payload', 'score',
            ]);

            if (isset($results[1]) && is_array($results[2])) {
                $payload = null;
                $score = 1;

                foreach ($results[2] as $i => $val) {
                    if ($val === 'response_payload') {
                        $payload = $results[2][$i + 1];
                    }
                    if ($val === 'score') {
                        $score = (float) $results[2][$i + 1];
                    }
                }

                // Similarity = 1 - CosineDistance
                if ($payload && (1 - $score) >= $threshold) {
                    return $payload;
                }
            }
        } catch (\Throwable $e) {
            // Index might not exist or Redis Stack features not available
            return null;
        }

        return null;
    }

    /**
     * Store the prompt and its LLM response in Redis.
     */
    public function store(string $prompt, array $embedding, string $response, int $ttl): void
    {
        $hash = md5($prompt);
        $exactKey = "sage:exact:{$hash}";
        $vectorKey = "sage:vector:{$hash}";

        // Store exact match key
        Redis::setex($exactKey, $ttl, $response);

        // Store vector data for RediSearch index
        // The index should be configured to track these keys
        Redis::hset($vectorKey, 'response_payload', $response);
        Redis::hset($vectorKey, 'embedding', pack('f*', ...$embedding));
        Redis::expire($vectorKey, $ttl);
    }
}
