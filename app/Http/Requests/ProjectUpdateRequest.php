<?php

namespace App\Http\Requests;

class ProjectUpdateRequest extends ProjectStoreRequest
{
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
        ];
    }
}
