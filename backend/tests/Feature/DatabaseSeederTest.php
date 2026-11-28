<?php

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
use App\Enums\IndexStatus;
use App\Models\Brief;
use App\Models\Competence;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\File;

it('peuple la base depuis le corpus et reste relançable', function () {
    $corpus = config('brieflab.corpus_path');
    $expectedCompetences = count(File::json($corpus.'/competences.json'));
    $expectedDocuments = count(File::glob($corpus.'/*.md'));

    $this->seed();
    $this->seed();

    expect(User::count())->toBe(2)
        ->and(Competence::count())->toBe($expectedCompetences)
        ->and(Document::count())->toBe($expectedDocuments)
        ->and(Brief::count())->toBe(1);

    $document = Document::where('type', 'referentiel')->firstOrFail();
    expect($document->index_status)->toBe(IndexStatus::NotIndexed)
        ->and($document->content)->not->toStartWith('---')
        ->and($document->creator->email)->toBe('formateur@brieflab.test');

    $brief = Brief::sole();
    expect($brief->status)->toBe(BriefStatus::Validated)
        ->and($brief->origin)->toBe(BriefOrigin::Human)
        ->and($brief->sources)->toBe([]);
});
