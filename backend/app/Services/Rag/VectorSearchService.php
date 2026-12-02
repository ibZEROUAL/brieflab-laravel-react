<?php

namespace App\Services\Rag;

use App\Enums\IndexStatus;
use App\Models\Document;
use App\Models\DocumentChunk;

class VectorSearchService
{


    /**
     * Create a new class instance.
     */
    public function __construct(private readonly EmbeddingService $embeddingService)
    {
        //
    }

    function embedQuestion(string $question): array
    {
        //get the first element because the res will be [[vector]]
        return $this->embeddingService->generate([$question])[0];
    }


    function searchForSimilarities(string $question, string $docType): array
    {
        $questionEmbedding = $this->embedQuestion($question);

        $topK = config('rag.retrieval.top_k');
        $threshold = config('rag.retrieval.similarity_threshold');

        return DocumentChunk::query()
            ->whereHas(function ($chunk){
                $doc = Document::query()->find($chunk->documentId);

                if ($doc->type != null and $doc->indexStatus==IndexStatus::Indexed){
                    return $chunk;
                }
            })
            ->select('id', 'document_id', 'chunk_index', 'content')
            ->selectVectorDistance('embedding', $questionEmbedding, $as = 'distance')
            ->whereVectorSimilarTo('embedding', $questionEmbedding, $threshold)
            ->limit($topK)
            ->get()
            ->map(function ($chunk) {
                $chunk->similarity = 1 - $chunk->distance;

                return $chunk;
            })
            ->toArray();
    }

}
