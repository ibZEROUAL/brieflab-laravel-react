<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * POST /api/briefs/generate — à implémenter par le candidat.
 */
class BriefGenerationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        return response()->json(
            ['message' => 'Non implémenté – tâche du candidat (génération de brief)'],
            Response::HTTP_NOT_IMPLEMENTED,
        );
    }
}
