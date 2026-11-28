<?php

namespace Database\Factories;

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
use App\Enums\CompetenceLevel;
use App\Enums\WorkMode;
use App\Models\Brief;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Brief>
 */
class BriefFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'context' => fake()->paragraph(),
            'user_stories' => [
                'En tant qu\'utilisateur, je veux me connecter afin d\'accéder à mon espace.',
                'En tant qu\'administrateur, je veux gérer les comptes afin de contrôler les accès.',
            ],
            'modalites' => [
                'mode' => fake()->randomElement(WorkMode::cases())->value,
                'dureeJours' => fake()->numberBetween(3, 10),
            ],
            'livrables' => ['Dépôt GitHub', 'README d\'installation'],
            'criteres_performance' => ['L\'application démarre en suivant le README.'],
            'modalites_evaluation' => 'Soutenance de 30 minutes.',
            'competences' => [
                ['code' => 'C1', 'niveau' => CompetenceLevel::N1->value],
            ],
            'status' => BriefStatus::Draft,
            'origin' => BriefOrigin::Human,
            'sources' => [],
            'created_by' => User::factory(),
        ];
    }

    public function validated(): static
    {
        return $this->state(fn () => ['status' => BriefStatus::Validated]);
    }
}
