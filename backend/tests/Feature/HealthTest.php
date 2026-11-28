<?php

use Illuminate\Support\Facades\Route;

it('répond ok sur /api/health sans authentification', function () {
    $this->getJson('/api/health')
        ->assertOk()
        ->assertExactJson(['status' => 'ok']);
});

it('ne renvoie aucune trace technique en cas d\'erreur serveur', function () {
    config(['app.debug' => true]);
    Route::get('/api/test-erreur-serveur', fn () => throw new RuntimeException('Détail interne'));

    $this->getJson('/api/test-erreur-serveur')
        ->assertStatus(500)
        ->assertExactJson(['message' => 'Erreur interne du serveur.']);
});

it('renvoie un 404 JSON en français pour une route inconnue', function () {
    $this->get('/api/route-inexistante')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Ressource introuvable.']);
});
