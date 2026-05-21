<?php

namespace App\Http\Controllers;

use App\Events\TaskStatusUpdated;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tasks = Task::query()
            ->with(['project.owner', 'assignee'])
            ->where(function ($query) use ($request): void {
                $query->where('assigned_to_id', $request->user()->id)
                    ->orWhereHas('project', function ($projectQuery) use ($request): void {
                        $projectQuery->where('owner_id', $request->user()->id);
                    });
            })
            ->latest()
            ->get();

        return response()->json($tasks);
    }

    public function store(TaskStoreRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $payload['status'] ??= config('tasks.default_status', 'pending');

        $task = Task::query()->create($payload);
        $task->load(['project.owner', 'assignee']);
        
        return response()->json($task, JsonResponse::HTTP_CREATED);
    }

    public function show(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTaskAccess($request, $task);

        return response()->json($task->load(['project.owner', 'assignee']));
    }

    public function update(TaskUpdateRequest $request, Task $task): JsonResponse
    {
        $this->authorizeTaskAccess($request, $task);

        $originalStatus = $task->status;

        $task->update($request->validated());

        $task = $task->fresh(['project.owner', 'assignee']);

        if ($originalStatus !== 'completed' && $task->status === 'completed') {
            TaskStatusUpdated::dispatch($task);
        }

        return response()->json($task);
    }

    public function destroy(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTaskAccess($request, $task);

        $task->delete();

        return response()->json(status: JsonResponse::HTTP_NO_CONTENT);
    }

    protected function authorizeTaskAccess(Request $request, Task $task): void
    {
        $userId = $request->user()->id;

        $task->loadMissing('project');

        abort_unless(
            $task->assigned_to_id === $userId || $task->project->owner_id === $userId,
            JsonResponse::HTTP_FORBIDDEN,
            'You are not allowed to access this task.'
        );
    }
}
