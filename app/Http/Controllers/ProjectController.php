<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Http\Requests\ProjectUpdateRequest;
use App\Jobs\ProcessTaskReport;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $projects = Project::query()
            ->with('owner')
            ->withCount('tasks')
            ->where('owner_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($projects);
    }

    public function store(ProjectStoreRequest $request): JsonResponse
    {
        $project = Project::query()->create([
            'title' => $request->string('title')->toString(),
            'description' => $request->string('description')->toString(),
            'owner_id' => $request->user()->id,
        ]);

        return response()->json(
            $project->load('owner')->loadCount('tasks'),
            Response::HTTP_CREATED
        );
    }

    public function show(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwner($request, $project);

        $project->load(['owner', 'tasks.assignee'])->loadCount('tasks');

        if ($request->boolean('report')) {
            ProcessTaskReport::dispatch($project);
        }

        return response()->json($project);
    }

    public function update(ProjectUpdateRequest $request, Project $project): JsonResponse
    {
        $this->authorizeOwner($request, $project);

        $project->update($request->validated());

        return response()->json(
            $project->fresh()->load('owner')->loadCount('tasks')
        );
    }

    public function destroy(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwner($request, $project);

        $project->delete();

        return response()->json(status: Response::HTTP_NO_CONTENT);
    }

    protected function authorizeOwner(Request $request, Project $project): void
    {
        abort_if(
            $request->user()?->id !== $project->owner_id,
            Response::HTTP_FORBIDDEN,
            'You do not own this project.'
        );
    }
}
