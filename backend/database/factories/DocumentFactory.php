<?php

namespace Database\Factories;

use App\Enums\DocumentType;
use App\Enums\IndexStatus;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'type' => fake()->randomElement(DocumentType::cases()),
            'source' => fake()->optional()->company(),
            'content' => '# '.fake()->sentence()."\n\n".implode("\n\n", fake()->paragraphs(3)),
            'index_status' => IndexStatus::NotIndexed,
            'created_by' => User::factory(),
        ];
    }
}
