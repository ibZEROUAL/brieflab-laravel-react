<?php

namespace App\Http\Requests\Brief;

class UpdateBriefRequest extends StoreBriefRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('brief'));
    }
}
