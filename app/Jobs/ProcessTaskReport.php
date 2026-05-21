<?php

namespace App\Jobs;

use App\Models\Project;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessTaskReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Project $project)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $summary = $this->project->tasks()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->toArray();

        Log::info('Project task report generated.', [
            'project_id' => $this->project->id,
            'summary' => $summary,
            'total_tasks' => array_sum($summary),
        ]);
    }
}
