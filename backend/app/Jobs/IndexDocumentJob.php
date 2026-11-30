<?php

namespace App\Jobs;

use App\Enums\IndexStatus;
use App\Models\Document;
use App\Models\DocumentChunk;
use App\Services\Rag\ChunkingService;
use App\Services\Rag\EmbeddingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Exceptions\FailoverableException;
use RuntimeException;
use Throwable;

class IndexDocumentJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function backoff(): array
    {
        return [10, 30];
    }

    /**
     * Create a new job instance.
     */
    public function __construct(public int $documentId)
    {
        //
    }

    /**
     * Execute the job.
     * @throws FailoverableException
     * @throws \Throwable
     */
    public function handle(
        ChunkingService $chunkingService,
        EmbeddingService $embeddingService
    ): void
    {
        $document = Document::query()->findOrFail($this->documentId);

        $chunks = $chunkingService->chunk($document->content);

        $embeddings = $embeddingService->generate($chunks);

        if (count($chunks) != count($embeddings)) throw new RuntimeException("chunks and embedding must have the same size");

        DB::transaction(function () use ($chunkingService, $document, $chunks, $embeddings) {
            $document->chunks()->delete();


        foreach ($chunks as $index => $chunk) {

            DocumentChunk::query()->create([
                'document_id' => $document->id,
                'chunk_index' => $index,
                'content' => $chunk,
                'size' => $chunkingService->estimateTokens($chunk),
                'embedding' => $embeddings[$index],
            ]);
        }

        $document->update([
            'index_status' => IndexStatus::Indexed,
            'indexed_at' => now()
        ]);

        });
    }


    public function failed(Throwable $exception): void
    {
        $document = Document::query()->find($this->documentId);
        if ($document) $document->update([
            'index_status'=> IndexStatus::Failed
        ]);
        
    }
}
