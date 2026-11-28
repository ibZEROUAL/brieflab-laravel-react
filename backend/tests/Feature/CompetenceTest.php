<?php

use App\Models\Competence;

it('liste les compétences et filtre par type', function () {
    actingAsUser();
    Competence::factory()->count(2)->create();
    Competence::factory()->transversale()->create();

    $this->getJson('/api/competences')
        ->assertOk()
        ->assertJsonCount(3, 'data');

    $this->getJson('/api/competences?type=transversale')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.type', 'transversale');
});

it('refuse un type de compétence inconnu', function () {
    actingAsUser();

    $this->getJson('/api/competences?type=inconnu')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['type']);
});
