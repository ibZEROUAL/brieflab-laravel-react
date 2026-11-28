<?php

namespace App\Http\Requests\Document;

use App\Enums\DocumentType;
use App\Http\Requests\PaginatedRequest;
use Illuminate\Validation\Rule;

class ListDocumentsRequest extends PaginatedRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
            'type' => ['sometimes', Rule::enum(DocumentType::class)],
            'q' => ['sometimes', 'nullable', 'string', 'max:200'],
        ];
    }
}
