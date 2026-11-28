<?php

namespace Database\Seeders;

use App\Enums\DocumentType;
use App\Enums\IndexStatus;
use App\Models\Document;
use App\Models\User;
use App\Support\MarkdownFile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Un document par fichier .md du corpus (front matter : titre, type, source).
 */
class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $formateur = User::where('email', UserSeeder::FORMATEUR_EMAIL)->firstOrFail();

        foreach (File::glob(config('brieflab.corpus_path').'/*.md') as $path) {
            $file = MarkdownFile::fromPath($path);

            $formateur->documents()->updateOrCreate(
                ['title' => $file->meta['titre'] ?? pathinfo($path, PATHINFO_FILENAME)],
                [
                    'type' => DocumentType::tryFrom($file->meta['type'] ?? '') ?? DocumentType::Autre,
                    'source' => $file->meta['source'] ?? null,
                    'content' => $file->body,
                    'index_status' => IndexStatus::NotIndexed,
                    'indexed_at' => null,
                ],
            );
        }
    }
}
