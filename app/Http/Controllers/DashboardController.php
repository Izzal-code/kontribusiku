<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $visibleProjects = Project::query()
            ->visibleTo($user)
            ->with('leader')
            ->withCount([
                'tasks',
                'tasks as approved_tasks_count' => fn ($query) => $query->where('status', 'approved'),
            ])
            ->latest()
            ->get();
        $projectIds = $visibleProjects->modelKeys();
        $taskScope = Task::query()->whereIn('project_id', $projectIds);

        $stats = [
            'active_projects' => $visibleProjects->where('status', 'active')->count(),
            'total_projects' => $visibleProjects->count(),
            'total_tasks' => $taskScope->count(),
            'waiting_review' => (clone $taskScope)->where('status', 'waiting_review')->count(),
            'approved' => (clone $taskScope)->where('status', 'approved')->count(),
        ];
        $tasks = (clone $taskScope)
            ->with(['project', 'assignee'])
            ->whereNotNull('due_date')
            ->where('status', '!=', 'approved')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $activity = ActivityLog::query()
            ->with(['user', 'subject'])
            ->visibleTo($user, $projectIds)
            ->latest()
            ->take(10)
            ->get();

        $contributions = (clone $taskScope)
            ->where('status', 'approved')
            ->whereNotNull('assignee_id')
            ->selectRaw('assignee_id, count(*) as approved_tasks_count')
            ->groupBy('assignee_id')
            ->orderByDesc('approved_tasks_count')
            ->take(5)
            ->with('assignee:id,name')
            ->get();

        return view('dashboard', compact('visibleProjects', 'tasks', 'activity', 'stats', 'contributions'));
    }
}
