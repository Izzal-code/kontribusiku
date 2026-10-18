<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.navigation', function ($view): void {
            $user = Auth::user();
            if (! $user) {
                $view->with('reviewCount', 0);

                return;
            }

            $visibleProjects = Project::query()->visibleTo($user)->select('projects.id');
            $reviewCount = Task::query()
                ->whereIn('project_id', $visibleProjects)
                ->where('status', 'waiting_review')
                ->count();

            $view->with('reviewCount', $reviewCount);
        });
    }
}
