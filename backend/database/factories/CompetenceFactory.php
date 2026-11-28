<?php

namespace Database\Factories;

use App\Enums\CompetenceType;
use App\Models\Competence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Competence>
 */
class CompetenceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('C##'),
            'type' => CompetenceType::Technique,
            'libelle' => fake()->sentence(6),
        ];
    }

    public function transversale(): static
    {
        return $this->state(fn () => [
            'code' => fake()->unique()->bothify('CT##'),
            'type' => CompetenceType::Transversale,
        ]);
    }
}
