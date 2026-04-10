<?php

namespace Fr3on\Sage\Drivers;

interface CacheDriver
{
    /**
     * Look for a semantic hit in the cache based on embedding or exact hash.
     * 
     * @param string $prompt
     * @param array<float> $embedding
     * @param float $threshold
     * @return string|null
     */
    public function find(string $prompt, array $embedding, float $threshold): ?string;

    /**
     * Store the prompt and its LLM response.
     *
     * @param string $prompt
     * @param array<float> $embedding
     * @param string $response
     * @param int $ttl
     * @return void
     */
    public function store(string $prompt, array $embedding, string $response, int $ttl): void;
}
