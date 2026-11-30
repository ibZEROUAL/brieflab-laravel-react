<?php

namespace App\Services\Rag;

use Laravel\Ai\Embeddings;
use Laravel\Ai\Exceptions\FailoverableException;

class EmbeddingService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * @throws FailoverableException
     */
    public function generate(array $texts): array
    {
        if (empty($texts)) {
            return [];
        }

        $response = Embeddings::for($texts)
            ->dimensions(config('ai.models.embedding_dimensions'))
            ->generate(
                config('ai.default_for_embeddings'),
                config('ai.models.embedding')
            );

        return $response->embeddings;
    }
}
