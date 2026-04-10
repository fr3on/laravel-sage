<?php

namespace Fr3on\Sage\Embedder;

use Laravel\Ai\Facades\Embeddings;

/**
 * Wraps the hypothetical Laravel AI SDK Embeddings generator.
 */
class AiSdkEmbedder
{
    /**
     * Generate an embedding vector for the given prompt.
     *
     * @return array<float>
     */
    public function generate(string $prompt): array
    {
        return Embeddings::for(config('sage.embedder'))->generate($prompt);
    }
}
