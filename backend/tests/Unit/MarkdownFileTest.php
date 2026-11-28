<?php

use App\Support\MarkdownFile;

it('sépare le front matter YAML du corps markdown', function () {
    $file = MarkdownFile::parse("---\ntitre: Mon guide\ntype: guide\nsource: Équipe\n---\n\n# Titre\n\nTexte.\n");

    expect($file->meta)->toBe(['titre' => 'Mon guide', 'type' => 'guide', 'source' => 'Équipe'])
        ->and($file->body)->toBe("# Titre\n\nTexte.");
});

it('accepte un fichier sans front matter', function () {
    $file = MarkdownFile::parse("# Titre\r\n\r\nTexte.");

    expect($file->meta)->toBe([])
        ->and($file->body)->toBe("# Titre\r\n\r\nTexte.");
});
