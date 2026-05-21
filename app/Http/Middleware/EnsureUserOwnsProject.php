<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserOwnsProject
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $project = $request->route('project');

        if (! $project instanceof Project) {
            $project = Project::query()->findOrFail($project);
            $request->route()->setParameter('project', $project);
        }

        if ($request->user()?->id !== $project->owner_id) {
            abort(Response::HTTP_FORBIDDEN, 'You do not own this project.');
        }

        return $next($request);
    }
}
