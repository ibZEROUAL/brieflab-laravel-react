<?php

use App\Models\Document;

function documentPayload(array $overrides = []): array
{
    return [
        'title' => 'Fiche sprint 9 – Déploiement',
        'type' => 'fiche_sprint',
        'source' => 'Équipe pédagogique',
        'content' => "# Sprint 9\n\nObjectifs du sprint…",
        ...$overrides,
    ];
}

it('liste les documents avec pagination et filtres', function () {
    actingAsUser();
    Document::factory()->count(3)->create(['type' => 'guide']);
    Document::factory()->create(['type' => 'referentiel', 'title' => 'Référentiel DWWM']);

    $this->getJson('/api/documents?perPage=2')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 4)
        ->assertJsonPath('meta.per_page', 2);

    $this->getJson('/api/documents?type=referentiel')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Référentiel DWWM');

    $this->getJson('/api/documents?q=dwwm')
        ->assertOk()
        ->assertJsonCount(1, 'data');
});

it('crée un document (201) rattaché à l\'utilisateur connecté', function () {
    $user = actingAsUser();

    $this->postJson('/api/documents', documentPayload())
        ->assertCreated()
        ->assertJsonPath('data.title', 'Fiche sprint 9 – Déploiement')
        ->assertJsonPath('data.indexStatus', 'not_indexed')
        ->assertJsonPath('data.indexedAt', null)
        ->assertJsonPath('data.createdBy.id', $user->id);

    $this->assertDatabaseHas('documents', [
        'title' => 'Fiche sprint 9 – Déploiement',
        'created_by' => $user->id,
    ]);
});

it('refuse un document invalide (422) avec des messages en français', function () {
    actingAsUser();

    $this->postJson('/api/documents', documentPayload([
        'title' => str_repeat('a', 201),
        'type' => 'inconnu',
        'content' => '',
    ]))
        ->assertUnprocessable()
        ->assertJsonStructure(['message', 'errors' => ['title', 'type', 'content']])
        ->assertJsonPath('errors.content.0', 'Le champ contenu est obligatoire.')
        ->assertJsonPath('errors.title.0', 'Le champ titre ne doit pas dépasser 200 caractères.');
});

it('affiche le détail d\'un document', function () {
    actingAsUser();
    $document = Document::factory()->create();

    $this->getJson("/api/documents/{$document->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $document->id)
        ->assertJsonPath('data.content', $document->content);
});

it('renvoie 404 pour un document inexistant', function () {
    actingAsUser();

    $this->getJson('/api/documents/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Ressource introuvable.']);
});

it('permet au propriétaire de modifier son document', function () {
    $user = actingAsUser();
    $document = Document::factory()->for($user, 'creator')->create();

    $this->putJson("/api/documents/{$document->id}", documentPayload(['title' => 'Titre modifié']))
        ->assertOk()
        ->assertJsonPath('data.title', 'Titre modifié');
});

it('interdit la modification par un autre utilisateur (403)', function () {
    actingAsUser();
    $document = Document::factory()->create();

    $this->putJson("/api/documents/{$document->id}", documentPayload())
        ->assertForbidden()
        ->assertExactJson(['message' => 'Action non autorisée.']);
});

it('permet au propriétaire de supprimer son document (204)', function () {
    $user = actingAsUser();
    $document = Document::factory()->for($user, 'creator')->create();

    $this->deleteJson("/api/documents/{$document->id}")->assertNoContent();

    $this->assertModelMissing($document);
});

it('interdit la suppression par un autre utilisateur (403)', function () {
    actingAsUser();
    $document = Document::factory()->create();

    $this->deleteJson("/api/documents/{$document->id}")->assertForbidden();

    $this->assertModelExists($document);
});
