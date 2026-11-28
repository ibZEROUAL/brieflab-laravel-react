<?php

namespace Database\Seeders;

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
use App\Enums\WorkMode;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Brief humain validé, construit à la main à partir de corpus/exemple-brief-reservations-laravel.md.
 */
class BriefSeeder extends Seeder
{
    public function run(): void
    {
        $formateur = User::where('email', UserSeeder::FORMATEUR_EMAIL)->firstOrFail();

        $formateur->briefs()->updateOrCreate(
            ['title' => 'Réservation de matériel pour un fablab « TadlaLab »'],
            [
                'context' => 'Le fablab « TadlaLab » de Béni Mellal prête du matériel (imprimantes 3D, kits Arduino, caméras) à ses membres. '
                    .'Les réservations se font aujourd\'hui sur papier et le matériel est souvent réservé deux fois. '
                    .'Tu es développeur web chez un prestataire local : tu dois développer l\'application Laravel qui gère les réservations.',
                'user_stories' => [
                    'En tant que membre, je veux consulter le matériel disponible à une date afin de choisir quoi réserver.',
                    'En tant que membre, je veux réserver un matériel sur une période afin de l\'utiliser pour mon projet.',
                    'En tant que membre, je veux annuler ma réservation afin de libérer le matériel.',
                    'En tant que gestionnaire, je veux ajouter, modifier et retirer du matériel afin de tenir l\'inventaire à jour.',
                    'En tant que gestionnaire, je veux voir toutes les réservations de la semaine afin de préparer le matériel.',
                    'En tant que système, je veux refuser une réservation qui chevauche une réservation existante afin d\'éviter les doubles réservations.',
                ],
                'modalites' => [
                    'mode' => WorkMode::Individuel->value,
                    'dureeJours' => 8,
                ],
                'livrables' => [
                    'Dépôt GitHub avec migrations, seeders et factories.',
                    'Vues Blade avec layout et composants.',
                    'Tests Pest des parcours principaux.',
                    'Pipeline CI GitHub Actions.',
                    'Guide de déploiement vérifié par un pair.',
                ],
                'criteres_performance' => [
                    'L\'application démarre depuis une copie propre en suivant le README.',
                    'Les modèles et les migrations concordent ; les relations Eloquent sont correctes.',
                    'La validation (Form Requests) refuse les données invalides avec des messages en français.',
                    'Les policies empêchent un membre de modifier la réservation d\'un autre membre.',
                    'Une réservation qui chevauche une autre est refusée (règle métier testée).',
                    'Un problème N+1 sur la liste des réservations est identifié et corrigé avec l\'eager loading.',
                ],
                'modalites_evaluation' => 'Soutenance de 45 minutes : démonstration (10 min), présentation du code (15 min), '
                    .'mise en situation (10 min), questions (10 min).',
                'competences' => [
                    ['code' => 'C5', 'niveau' => 'N2'],
                    ['code' => 'C6', 'niveau' => 'N2'],
                    ['code' => 'C7', 'niveau' => 'N2'],
                    ['code' => 'C8', 'niveau' => 'N1'],
                    ['code' => 'CT1', 'niveau' => 'N2'],
                    ['code' => 'CT6', 'niveau' => 'N2'],
                ],
                'status' => BriefStatus::Validated,
                'origin' => BriefOrigin::Human,
                'sources' => [],
            ],
        );
    }
}
