<?php

namespace Fr3on\Sage\Drivers;

interface CacheDriver
{
    /**
     * Look for a semantic hit in the cache based on embedding or exact hash.
     *
     * @param  array<float>  $embedding
     */
    public function find(string $prompt, array $embedding, float $threshold): ?string;

    /**
     * Store the prompt and its LLM response.
     *
     * @param  array<float>  $embedding
     */
    public function store(string $prompt, array $embedding, string $response, int $ttl): void;
}
