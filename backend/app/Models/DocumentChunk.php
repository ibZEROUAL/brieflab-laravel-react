<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsVector;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentChunk extends Model
{

    protected $fillable = [
        'document_id',
        'chunk_index',
        'content',
        'size',
        'embedding',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');

    }

    protected function casts(): array
    {
        return [
            'embedding' => AsVector::class,
            'chunk_index' => 'integer',
            'size' => 'integer',
        ];
    }
}
