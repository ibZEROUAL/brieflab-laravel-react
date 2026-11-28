<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * POST /api/documents/{document}/index — à implémenter par le candidat.
 */
class DocumentIndexController extends Controller
{
    public function __invoke(Document $document): JsonResponse
    {
        return response()->json(
            ['message' => 'Non implémenté – tâche du candidat (indexation)'],
            Response::HTTP_NOT_IMPLEMENTED,
        );
    }
}
