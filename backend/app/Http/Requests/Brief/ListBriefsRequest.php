<?php

namespace App\Http\Requests\Brief;

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
use App\Http\Requests\PaginatedRequest;
use Illuminate\Validation\Rule;

class ListBriefsRequest extends PaginatedRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
            'status' => ['sometimes', Rule::enum(BriefStatus::class)],
            'origin' => ['sometimes', Rule::enum(BriefOrigin::class)],
        ];
    }
}
