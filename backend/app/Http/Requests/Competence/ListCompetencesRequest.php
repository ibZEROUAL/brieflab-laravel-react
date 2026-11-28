<?php

namespace App\Http\Requests\Competence;

use App\Enums\CompetenceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListCompetencesRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['sometimes', Rule::enum(CompetenceType::class)],
        ];
    }
}
