<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Http\Requests\Document\ListDocumentsRequest;
use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DocumentController extends Controller
{
    public function index(ListDocumentsRequest $request): AnonymousResourceCollection
    {
        $documents = Document::query()
            ->with('creator')
            ->when(
                $request->enum('type', DocumentType::class),
                fn (Builder $query, DocumentType $type) => $query->ofType($type),
            )
            ->when(
                $request->validated('q'),
                fn (Builder $query, string $search) => $query->titleContains($search),
            )
            ->latest('id')
            ->paginate($request->perPage())
            ->withQueryString();

        return DocumentResource::collection($documents);
    }

    public function store(StoreDocumentRequest $request): JsonResponse
    {
        $document = $request->user()->documents()->create($request->validated());

        return DocumentResource::make($document->load('creator'))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Document $document): DocumentResource
    {
        return DocumentResource::make($document->load('creator'));
    }

    public function update(UpdateDocumentRequest $request, Document $document): DocumentResource
    {
        $document->update($request->validated());

        return DocumentResource::make($document->load('creator'));
    }

    public function destroy(Document $document): Response
    {
        Gate::authorize('delete', $document);

        $document->delete();

        return response()->noContent();
    }
}
