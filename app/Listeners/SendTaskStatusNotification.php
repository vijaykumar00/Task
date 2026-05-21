<?php

namespace App\Listeners;

use App\Events\TaskStatusUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendTaskStatusNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TaskStatusUpdated $event): void
    {
        Log::info('Task completed notification queued.', [
            'task_id' => $event->task->id,
            'title' => $event->task->title,
            'project_id' => $event->task->project_id,
            'assigned_to_id' => $event->task->assigned_to_id,
        ]);
    }
}
