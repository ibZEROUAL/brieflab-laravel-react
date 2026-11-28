<?php

use App\Models\Brief;
use App\Models\Competence;

beforeEach(function () {
    Competence::factory()->create(['code' => 'C5']);
    Competence::factory()->transversale()->create(['code' => 'CT1']);
});

function briefPayload(array $overrides = []): array
{
    return [
        'title' => 'Gestion d\'une bibliothèque',
        'context' => 'Une médiathèque veut informatiser ses prêts.',
        'userStories' => ['En tant que lecteur, je veux emprunter un livre afin de le lire chez moi.'],
        'modalites' => ['mode' => 'groupe', 'dureeJours' => 5],
        'livrables' => ['Dépôt GitHub'],
        'criteresPerformance' => ['Les prêts en retard sont signalés.'],
        'modalitesEvaluation' => 'Soutenance de 30 minutes.',
        'competences' => [
            ['code' => 'C5', 'niveau' => 'N2'],
            ['code' => 'CT1', 'niveau' => 'N1'],
        ],
        ...$overrides,
    ];
}

it('crée un brief humain en brouillon (201)', function () {
    $user = actingAsUser();

    $this->postJson('/api/briefs', briefPayload())
        ->assertCreated()
        ->assertJsonPath('data.status', 'draft')
        ->assertJsonPath('data.origin', 'human')
        ->assertJsonPath('data.sources', [])
        ->assertJsonPath('data.modalites', ['mode' => 'groupe', 'dureeJours' => 5])
        ->assertJsonPath('data.competences.0', ['code' => 'C5', 'niveau' => 'N2'])
        ->assertJsonPath('data.createdBy.id', $user->id);
});

it('refuse un code de compétence inexistant (422)', function () {
    actingAsUser();

    $this->postJson('/api/briefs', briefPayload([
        'competences' => [['code' => 'C99', 'niveau' => 'N1']],
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'competences.0.code' => 'La valeur sélectionnée pour code de compétence est invalide.',
        ]);
});

it('refuse un brief incomplet (422)', function () {
    actingAsUser();

    $this->postJson('/api/briefs', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'title', 'context', 'userStories', 'modalites', 'livrables',
            'criteresPerformance', 'modalitesEvaluation', 'competences',
        ]);
});

it('liste les briefs filtrés par statut', function () {
    actingAsUser();
    Brief::factory()->count(2)->create();
    Brief::factory()->validated()->create();

    $this->getJson('/api/briefs?status=validated')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('meta.total', 1);
});

it('valide un brief', function () {
    actingAsUser();
    $brief = Brief::factory()->create();

    $this->patchJson("/api/briefs/{$brief->id}/validate")
        ->assertOk()
        ->assertJsonPath('data.status', 'validated');
});

it('permet au propriétaire de modifier son brief', function () {
    $user = actingAsUser();
    $brief = Brief::factory()->for($user, 'creator')->create();

    $this->putJson("/api/briefs/{$brief->id}", briefPayload(['title' => 'Titre modifié']))
        ->assertOk()
        ->assertJsonPath('data.title', 'Titre modifié');
});

it('interdit la modification d\'un brief par un autre utilisateur (403)', function () {
    actingAsUser();
    $brief = Brief::factory()->create();

    $this->putJson("/api/briefs/{$brief->id}", briefPayload())->assertForbidden();
});

it('permet au propriétaire de supprimer son brief (204)', function () {
    $user = actingAsUser();
    $brief = Brief::factory()->for($user, 'creator')->create();

    $this->deleteJson("/api/briefs/{$brief->id}")->assertNoContent();

    $this->assertModelMissing($brief);
});

it('interdit la suppression d\'un brief par un autre utilisateur (403)', function () {
    actingAsUser();
    $brief = Brief::factory()->create();

    $this->deleteJson("/api/briefs/{$brief->id}")->assertForbidden();

    $this->assertModelExists($brief);
});
