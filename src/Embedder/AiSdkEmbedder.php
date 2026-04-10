<?php

namespace Fr3on\Sage\Embedder;

/**
 * Wraps the hypothetical Laravel AI SDK Embeddings generator.
 */
class AiSdkEmbedder
{
    /**
     * Generate an embedding vector for the given prompt.
     * 
     * @param string $prompt
     * @return array<float>
     */
    public function generate(string $prompt): array
    {
        return \Laravel\Ai\Facades\Embeddings::for(config('sage.embedder'))->generate($prompt);
    }
}
