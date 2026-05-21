<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class TaskUpdateRequest extends TaskStoreRequest
{
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'nullable', Rule::in(['pending', 'in_progress', 'completed'])],
            'priority' => ['sometimes', 'required', Rule::in(config('tasks.priorities', []))],
            'assigned_to_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
            'project_id' => ['sometimes', 'required', 'integer', 'exists:projects,id'],
            'due_date' => ['sometimes', 'required', 'date', 'after_or_equal:today'],
        ];
    }
}
