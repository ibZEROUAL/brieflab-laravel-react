<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * POST /api/ask — à implémenter par le candidat.
 */
class AskController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        return response()->json(
            ['message' => 'Non implémenté – tâche du candidat (RAG)'],
            Response::HTTP_NOT_IMPLEMENTED,
        );
    }
}
