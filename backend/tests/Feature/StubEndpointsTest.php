<?php

use App\Models\Document;

it('renvoie 501 sur l\'indexation d\'un document', function () {
    actingAsUser();
    $document = Document::factory()->create();

    $this->postJson("/api/documents/{$document->id}/index")
        ->assertStatus(501)
        ->assertExactJson(['message' => 'Non implémenté – tâche du candidat (indexation)']);
});

it('renvoie 501 sur la génération de brief', function () {
    actingAsUser();

    $this->postJson('/api/briefs/generate')
        ->assertStatus(501)
        ->assertExactJson(['message' => 'Non implémenté – tâche du candidat (génération de brief)']);
});

it('renvoie 501 sur /ask', function () {
    actingAsUser();

    $this->postJson('/api/ask')
        ->assertStatus(501)
        ->assertExactJson(['message' => 'Non implémenté – tâche du candidat (RAG)']);
});

it('protège les endpoints stub par l\'authentification', function (string $uri) {
    $this->postJson($uri)->assertUnauthorized();
})->with(['/api/documents/1/index', '/api/briefs/generate', '/api/ask']);
