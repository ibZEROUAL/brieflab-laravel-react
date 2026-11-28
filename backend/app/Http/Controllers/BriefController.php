<?php

namespace App\Http\Controllers;

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
use App\Http\Requests\Brief\ListBriefsRequest;
use App\Http\Requests\Brief\StoreBriefRequest;
use App\Http\Requests\Brief\UpdateBriefRequest;
use App\Http\Resources\BriefResource;
use App\Models\Brief;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class BriefController extends Controller
{
    public function index(ListBriefsRequest $request): AnonymousResourceCollection
    {
        $briefs = Brief::query()
            ->with('creator')
            ->when(
                $request->enum('status', BriefStatus::class),
                fn (Builder $query, BriefStatus $status) => $query->ofStatus($status),
            )
            ->when(
                $request->enum('origin', BriefOrigin::class),
                fn (Builder $query, BriefOrigin $origin) => $query->ofOrigin($origin),
            )
            ->latest('id')
            ->paginate($request->perPage())
            ->withQueryString();

        return BriefResource::collection($briefs);
    }

    /**
     * Création manuelle : le brief est rédigé par un humain, en brouillon, sans sources.
     */
    public function store(StoreBriefRequest $request): JsonResponse
    {
        $brief = $request->user()->briefs()->create([
            ...$request->toModelAttributes(),
            'status' => BriefStatus::Draft,
            'origin' => BriefOrigin::Human,
            'sources' => [],
        ]);

        return BriefResource::make($brief->load('creator'))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Brief $brief): BriefResource
    {
        return BriefResource::make($brief->load('creator'));
    }

    public function update(UpdateBriefRequest $request, Brief $brief): BriefResource
    {
        $brief->update($request->toModelAttributes());

        return BriefResource::make($brief->load('creator'));
    }

    /**
     * Validation pédagogique d'un brief : ouverte à toute l'équipe (pas seulement à l'auteur).
     */
    public function markAsValidated(Brief $brief): BriefResource
    {
        $brief->update(['status' => BriefStatus::Validated]);

        return BriefResource::make($brief->load('creator'));
    }

    public function destroy(Brief $brief): Response
    {
        Gate::authorize('delete', $brief);

        $brief->delete();

        return response()->noContent();
    }
}
