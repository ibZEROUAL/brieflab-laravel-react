<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\IndexStatus;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Document pédagogique (référentiel, fiche sprint, brief, guide…) au format markdown.
 */
/**
 * @property int $id
 * @property string $content
 * @property string $title
 */
#[Fillable(['title', 'type', 'source', 'content', 'index_status', 'indexed_at'])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'index_status' => IndexStatus::NotIndexed->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'index_status' => IndexStatus::class,
            'indexed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(DocumentChunk::class);
    }

    /**
     * @param  Builder<Document>  $query
     */
    #[Scope]
    protected function ofType(Builder $query, DocumentType $type): void
    {
        $query->where('type', $type);
    }

    /**
     * Filtre les documents dont le titre contient le texte donné (insensible à la casse).
     *
     * @param  Builder<Document>  $query
     */
    #[Scope]
    protected function titleContains(Builder $query, string $search): void
    {
        $query->whereLike('title', '%'.$search.'%');
    }
}
