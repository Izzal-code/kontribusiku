<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\WorkEvidence;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $projectIds = Project::query()->visibleTo($user)->pluck('id')->all();
        $selectedProject = null;
        $activityQuery = ActivityLog::query()
            ->with(['user', 'subject'])
            ->visibleTo($user, $projectIds);

        if ($request->filled('project_id')) {
            $selectedProject = Project::findOrFail($request->integer('project_id'));
            $this->authorize('view', $selectedProject);
            $taskIds = Task::query()->where('project_id', $selectedProject->id)->select('id');
            $activityQuery->where(function ($query) use ($selectedProject, $taskIds) {
                $query->where(function ($subjectQuery) use ($selectedProject) {
                    $subjectQuery->where('subject_type', Project::class)
                        ->where('subject_id', $selectedProject->id);
                })->orWhere(function ($subjectQuery) use ($taskIds) {
                    $subjectQuery->where('subject_type', Task::class)
                        ->whereIn('subject_id', $taskIds);
                })->orWhere(function ($subjectQuery) use ($taskIds) {
                    $subjectQuery->where('subject_type', WorkEvidence::class)
                        ->whereIn('subject_id', function ($evidenceQuery) use ($taskIds) {
                            $evidenceQuery->select('id')
                                ->from('work_evidence')
                                ->whereIn('task_id', $taskIds);
                        });
                });
            });
        }

        $activities = $activityQuery->latest()->paginate(20)->withQueryString();

        return view('activities.index', compact('activities', 'selectedProject'));
    }
}
