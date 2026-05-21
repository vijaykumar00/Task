<?php

namespace App\Providers;

use App\Console\Commands\CleanupTasksCommand;
use App\Events\TaskStatusUpdated;
use App\Listeners\SendTaskStatusNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(TaskStatusUpdated::class, SendTaskStatusNotification::class);

        $this->commands([
            CleanupTasksCommand::class,
        ]);
    }
}
