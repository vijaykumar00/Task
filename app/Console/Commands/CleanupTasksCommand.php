<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CleanupTasksCommand extends Command
{
    protected $signature = 'tasks:cleanup {--days=30 : Delete tasks created before this many days ago} {--force : Skip confirmation}';

    protected $description = 'Delete tasks older than the specified number of days.';

    public function handle(): int
    {
        $days = max((int) $this->option('days'), 1);
        $threshold = now()->subDays($days);

        if (! $this->option('force') && ! $this->confirm("Delete tasks created before {$threshold->toDateTimeString()}?")) {
            $this->info('Cleanup cancelled.');

            return self::SUCCESS;
        }

        $deleted = Task::query()
            ->where('created_at', '<', $threshold)
            ->delete();

        $this->info("Deleted {$deleted} task(s).");

        return self::SUCCESS;
    }
}
