<?php

namespace Fr3on\Sage\Drivers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseDriver implements CacheDriver
{
    /**
     * The database table for sage cache.
     */
    const TABLE = 'sage_cache';

    public function find(string $prompt, array $embedding, float $threshold): ?string
    {
        $hash = md5($prompt);

        // Exact match check first (~0ms)
        $exact = DB::table(self::TABLE)
            ->where('prompt_hash', $hash)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->first();

        if ($exact) {
            return $exact->response_payload;
        }

        // Semantic embedding lookup using pgvector's cosine distance `<=>` operator
        // Note: For actual pgvector compatibility, the query requires binding the array mapped to string format '[0.1, 0.2, ...]'
        $vectorString = '[' . implode(',', $embedding) . ']';
        
        $semantic = DB::table(self::TABLE)
             ->select('response_payload')
             ->selectRaw('1 - (embedding <=> ?::vector) AS similarity', [$vectorString])
             ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
             })
             ->having('similarity', '>=', $threshold)
             ->orderByDesc('similarity')
             ->first();

        if ($semantic) {
            return $semantic->response_payload;
        }

        return null;
    }

    public function store(string $prompt, array $embedding, string $response, int $ttl): void
    {
        $vectorString = '[' . implode(',', $embedding) . ']';

        DB::table(self::TABLE)->insert([
            'prompt_hash' => md5($prompt),
            // Bind the vector via raw query statement block if required, but DB::raw handles raw injection carefully
            // In a real framework execution we use `DB::raw()` or string bindings compatible with pgvector.
            'embedding' => $vectorString, 
            'response_payload' => $response,
            'expires_at' => now()->addSeconds($ttl),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
