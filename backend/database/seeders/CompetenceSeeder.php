<?php

namespace Database\Seeders;

use App\Models\Competence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Compétences du référentiel, depuis corpus/competences.json.
 */
class CompetenceSeeder extends Seeder
{
    public function run(): void
    {
        $path = config('brieflab.corpus_path').'/competences.json';

        foreach (File::json($path, JSON_THROW_ON_ERROR) as $competence) {
            Competence::updateOrCreate(
                ['code' => $competence['code']],
                ['type' => $competence['type'], 'libelle' => $competence['libelle']],
            );
        }
    }
}
