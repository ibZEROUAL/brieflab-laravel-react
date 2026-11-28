<?php

namespace App\Http\Requests\Document;

class UpdateDocumentRequest extends StoreDocumentRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('document'));
    }
}
