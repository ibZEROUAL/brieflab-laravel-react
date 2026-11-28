<?php

use App\Models\User;

it('inscrit un utilisateur et renvoie un token', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Nouvelle Formatrice',
        'email' => 'nouvelle@brieflab.test',
        'password' => 'motdepasse',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']])
        ->assertJsonPath('user.email', 'nouvelle@brieflab.test');

    $this->assertDatabaseHas('users', ['email' => 'nouvelle@brieflab.test']);
});

it('refuse une inscription invalide avec des messages en français', function () {
    User::factory()->create(['email' => 'pris@brieflab.test']);

    $this->postJson('/api/auth/register', [
        'name' => '',
        'email' => 'pris@brieflab.test',
        'password' => 'court',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password'])
        ->assertJsonPath('errors.password.0', 'Le champ mot de passe doit contenir au moins 8 caractères.');
});

it('connecte un utilisateur avec des identifiants valides', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']])
        ->assertJsonPath('user.id', $user->id);
});

it('renvoie 401 avec des identifiants invalides', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'mauvais-mot-de-passe',
    ])
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Identifiants invalides.']);
});

it('renvoie 401 sans token sur une route protégée', function (string $uri) {
    $this->get($uri)
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Non authentifié.']);
})->with(['/api/auth/me', '/api/documents', '/api/briefs', '/api/competences']);

it('renvoie l\'utilisateur courant', function () {
    $user = actingAsUser();

    $this->getJson('/api/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email);
});

it('révoque le token à la déconnexion', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/auth/logout')
        ->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});
