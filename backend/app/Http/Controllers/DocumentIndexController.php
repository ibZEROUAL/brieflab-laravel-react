<?php

namespace App\Http\Controllers;

use App\Enums\IndexStatus;
use App\Jobs\IndexDocumentJob;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

/**
 * POST /api/documents/{document}/index — à implémenter par le candidat.
 */
class DocumentIndexController extends Controller
{
    public function __invoke(Document $document): JsonResponse
    {
        Gate::authorize('update', $document);

        if ($document->index_status == 'IndexStatus::Pending') {
            return response()->json(
                ['message' => 'indexation déjà en cours'],
                Response::HTTP_ACCEPTED,
            );
        }

        $document->update([
            'index_status'=> IndexStatus::Pending
        ]);

        IndexDocumentJob::dispatch($document->id);

        return response()->json(
            ['message' => 'indexation en cours '],
            Response::HTTP_ACCEPTED,
        );
    }
}
