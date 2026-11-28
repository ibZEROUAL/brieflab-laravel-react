<?php

namespace App\Models;

use App\Enums\CompetenceType;
use Database\Factories\CompetenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Compétence du référentiel (lecture seule via l'API, seedée depuis corpus/competences.json).
 */
#[Fillable(['code', 'type', 'libelle'])]
class Competence extends Model
{
    /** @use HasFactory<CompetenceFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CompetenceType::class,
        ];
    }

    /**
     * @param  Builder<Competence>  $query
     */
    #[Scope]
    protected function ofType(Builder $query, CompetenceType $type): void
    {
        $query->where('type', $type);
    }
}
