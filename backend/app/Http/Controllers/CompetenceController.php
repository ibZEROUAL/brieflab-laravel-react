<?php

namespace App\Http\Controllers;

use App\Enums\CompetenceType;
use App\Http\Requests\Competence\ListCompetencesRequest;
use App\Http\Resources\CompetenceResource;
use App\Models\Competence;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompetenceController extends Controller
{
    public function index(ListCompetencesRequest $request): AnonymousResourceCollection
    {
        $competences = Competence::query()
            ->when(
                $request->enum('type', CompetenceType::class),
                fn (Builder $query, CompetenceType $type) => $query->ofType($type),
            )
            ->orderBy('id')
            ->get();

        return CompetenceResource::collection($competences);
    }
}
