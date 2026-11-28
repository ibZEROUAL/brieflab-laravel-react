<?php

namespace App\Models;

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
use Database\Factories\BriefFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Brief projet structuré.
 *
 * Champs JSON :
 * - user_stories, livrables, criteres_performance : list<string>
 * - modalites : array{mode: 'individuel'|'groupe', dureeJours: int}
 * - competences : list<array{code: string, niveau: 'N1'|'N2'|'N3'}>
 * - sources : list<mixed> (vide pour un brief rédigé par un humain)
 */
#[Fillable([
    'title',
    'context',
    'user_stories',
    'modalites',
    'livrables',
    'criteres_performance',
    'modalites_evaluation',
    'competences',
    'status',
    'origin',
    'sources',
])]
class Brief extends Model
{
    /** @use HasFactory<BriefFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => BriefStatus::Draft->value,
        'origin' => BriefOrigin::Human->value,
        'sources' => '[]',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_stories' => 'array',
            'modalites' => 'array',
            'livrables' => 'array',
            'criteres_performance' => 'array',
            'competences' => 'array',
            'sources' => 'array',
            'status' => BriefStatus::class,
            'origin' => BriefOrigin::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @param  Builder<Brief>  $query
     */
    #[Scope]
    protected function ofStatus(Builder $query, BriefStatus $status): void
    {
        $query->where('status', $status);
    }

    /**
     * @param  Builder<Brief>  $query
     */
    #[Scope]
    protected function ofOrigin(Builder $query, BriefOrigin $origin): void
    {
        $query->where('origin', $origin);
    }
}
