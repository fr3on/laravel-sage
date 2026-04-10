<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Content Driver
    |--------------------------------------------------------------------------
    |
    | Storage driver: 'database' (pgvector) or 'redis' (RediSearch)
    | 'database' works out of the box on any Postgres app using pgvector.
    | 'redis' requires Redis Stack / RediSearch module.
    |
    */
    'driver' => env('SAGE_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Cosine Similarity Threshold
    |--------------------------------------------------------------------------
    |
    | Cosine similarity threshold — 0.0 (anything matches) to 1.0 (exact only)
    | 0.92 is a good starting point. Tune based on your domain.
    |
    */
    'threshold' => env('SAGE_THRESHOLD', 0.92),

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    */
    'ttl' => env('SAGE_TTL', 86400),

    /*
    |--------------------------------------------------------------------------
    | Text Embeddings Provider
    |--------------------------------------------------------------------------
    |
    | Embedding provider (uses your Laravel AI SDK provider by default)
    |
    */
    'embedder' => 'openai',

    /*
    |--------------------------------------------------------------------------
    | Exclusion Logic
    |--------------------------------------------------------------------------
    |
    | Bypass cache for long conversations (avoids false positives)
    |
    */
    'skip_after_turns' => 4,

    /*
    |--------------------------------------------------------------------------
    | Integrations
    |--------------------------------------------------------------------------
    |
    | Record hit/miss stats for the Pulse card
    |
    */
    'pulse' => true,

    /*
    |--------------------------------------------------------------------------
    | Skipped Agents
    |--------------------------------------------------------------------------
    |
    | Never cache these agents (useful for time-sensitive or user-specific agents)
    |
    */
    'exclude_agents' => [
        // App\Ai\Agents\RealtimePricingAgent::class,
    ],
];
