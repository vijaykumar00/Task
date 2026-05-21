<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed'])],
            'priority' => ['required', Rule::in(config('tasks.priorities', []))],
            'assigned_to_id' => ['nullable', 'integer', 'exists:users,id'],
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $projectId = $this->integer('project_id');

            if (! $projectId) {
                return;
            }

            $project = Project::query()->find($projectId);

            if ($project && $project->owner_id !== $this->user()?->id) {
                $validator->errors()->add('project_id', 'You can only create tasks for your own projects.');
            }
        });
    }
}
