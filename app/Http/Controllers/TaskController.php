<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $projectId = $request->query('project_id');
        $status = $request->query('status');
        $priority = $request->query('priority');
        $assigneeId = $request->query('assignee_id');
        $label = $request->query('label');
        $search = $request->query('search');
        $viewMode = $request->query('view', 'board') === 'list' ? 'list' : 'board';

        $projectOptions = Project::query()
            ->visibleTo($user)
            ->with(['leader', 'members'])
            ->orderBy('name')
            ->get();

        $taskQuery = Task::query()
            ->with(['project', 'assignee', 'creator'])
            ->withCount('evidences')
            ->whereIn('project_id', $projectOptions->modelKeys())
            ->when($projectId, fn ($query) => $query->where('project_id', $projectId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($priority, fn ($query) => $query->where('priority', $priority))
            ->when($assigneeId, fn ($query) => $query->where('assignee_id', $assigneeId))
            ->when($label, fn ($query) => $query->where('label', $label))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('title', 'like', '%'.$search.'%');
                    if (ctype_digit($search)) {
                        $searchQuery->orWhere('id', (int) $search);
                    }
                });
            });

        $tasks = $viewMode === 'list'
            ? (clone $taskQuery)->latest()->paginate(20)->withQueryString()
            : (clone $taskQuery)->orderByRaw("CASE status WHEN 'not_started' THEN 1 WHEN 'needs_revision' THEN 2 WHEN 'in_progress' THEN 3 WHEN 'waiting_review' THEN 4 ELSE 5 END")
                ->orderBy('due_date')
                ->orderByDesc('updated_at')
                ->get();

        $assigneeIds = $projectOptions
            ->flatMap(fn ($project) => $project->members->pluck('id')->push($project->leader_id))
            ->unique()
            ->all();
        $assignees = User::query()->whereIn('id', $assigneeIds)->orderBy('name')->get();
        $labels = Task::query()
            ->whereIn('project_id', $projectOptions->modelKeys())
            ->whereNotNull('label')
            ->where('label', '!=', '')
            ->distinct()
            ->orderBy('label')
            ->pluck('label');
        $selectedProject = $projectOptions->firstWhere('id', (int) $projectId);
        $resultCount = $viewMode === 'list' ? $tasks->total() : $tasks->count();

        return view('tasks.index', compact('tasks', 'projectOptions', 'assignees', 'labels', 'selectedProject', 'viewMode', 'resultCount'));
    }

    public function create(): View
    {
        abort_unless(
            auth()->user()->isAdministrator() || auth()->user()->isProjectLeader(),
            403,
            'Only administrators and project leads can create issues.'
        );

        $projects = Project::query()
            ->with(['leader', 'members'])
            ->when(! auth()->user()->isAdministrator(), function ($query) {
                $query->where('leader_id', auth()->id());
            })
            ->orderBy('name')
            ->get();

        $assigneeIds = $projects
            ->flatMap(fn ($project) => $project->members->pluck('id')->push($project->leader_id))
            ->unique()
            ->all();
        $assignees = User::query()->whereIn('id', $assigneeIds)->orderBy('name')->get();

        return view('tasks.create', compact('projects', 'assignees'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->isAdministrator() || $request->user()->isProjectLeader(),
            403,
            'Only administrators and project leads can create issues.'
        );

        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
            'completion_criteria' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['nullable', 'in:not_started,in_progress'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorize('update', $project);
        $allowedAssigneeIds = $project->members()->pluck('users.id')->push($project->leader_id);
        if (! empty($validated['assignee_id']) && ! $allowedAssigneeIds->contains((int) $validated['assignee_id'])) {
            return back()->withErrors(['assignee_id' => 'The assignee must be a member of the selected project.'])->withInput();
        }

        $task = Task::create([
            'project_id' => $project->id,
            'created_by' => auth()->id(),
            'assignee_id' => $validated['assignee_id'] ?? null,
            'title' => $validated['title'],
            'label' => $validated['label'] ?? null,
            'description' => $validated['description'],
            'completion_criteria' => $validated['completion_criteria'],
            'priority' => $validated['priority'],
            'status' => $validated['status'] ?? 'not_started',
            'start_date' => $validated['start_date'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
        ]);

        ActivityLog::record('task_created', auth()->user(), 'Issue created: '.$task->title, $task, ['project' => $project->name]);

        return redirect()->route('tasks.show', $task)->with('success', 'Issue created.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);
        $task->load(['project', 'assignee', 'creator', 'evidences.user', 'evidences.reviews.reviewer']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        $projects = Project::query()
            ->with(['leader', 'members'])
            ->when(! auth()->user()->isAdministrator(), function ($query) use ($task) {
                if (auth()->user()->isProjectLeader()) {
                    $query->where(function ($projectQuery) use ($task) {
                        $projectQuery->where('leader_id', auth()->id())
                            ->orWhereKey($task->project_id);
                    });
                } else {
                    $query->whereKey($task->project_id);
                }
            })
            ->orderBy('name')
            ->get();
        $assigneeIds = $projects
            ->flatMap(fn ($project) => $project->members->pluck('id')->push($project->leader_id))
            ->unique()
            ->all();
        $assignees = User::query()->whereIn('id', $assigneeIds)->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'projects', 'assignees'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
            'completion_criteria' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:not_started,in_progress,waiting_review,needs_revision,approved'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'reopen_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $destinationProject = Project::findOrFail($validated['project_id']);
        $this->authorize('view', $destinationProject);
        if ((int) $destinationProject->id !== (int) $task->project_id
            && ! auth()->user()->isAdministrator()
            && (int) $destinationProject->leader_id !== (int) auth()->id()) {
            abort(403, 'You can only move issues to projects you lead.');
        }

        $allowedAssigneeIds = $destinationProject->members()->pluck('users.id')->push($destinationProject->leader_id);
        if (! empty($validated['assignee_id']) && ! $allowedAssigneeIds->contains((int) $validated['assignee_id'])) {
            return back()->withErrors(['assignee_id' => 'The assignee must be a member of the selected project.'])->withInput();
        }

        if ($task->status === 'approved' && $validated['status'] !== 'approved') {
            if (empty($validated['reopen_reason'])) {
                return back()->withErrors(['reopen_reason' => 'A reason is required to reopen a completed issue.'])->withInput();
            }
        }

        if ($validated['status'] === 'waiting_review'
            && ! $task->evidences()->where('status', 'submitted')->exists()) {
            return back()->withErrors(['status' => 'Submit work evidence before moving this issue to In Review.'])->withInput();
        }

        if ($validated['status'] === 'approved'
            && ! $task->evidences()->where('status', 'approved')->exists()) {
            return back()->withErrors(['status' => 'This issue can only be marked Done after its evidence is approved.'])->withInput();
        }

        $task->update([
            'project_id' => $validated['project_id'],
            'assignee_id' => $validated['assignee_id'] ?? null,
            'title' => $validated['title'],
            'label' => $validated['label'] ?? null,
            'description' => $validated['description'],
            'completion_criteria' => $validated['completion_criteria'],
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'start_date' => $validated['start_date'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
        ]);

        ActivityLog::record('task_updated', auth()->user(), 'Issue updated: '.$task->title, $task, [
            'status' => $task->status,
            'reopen_reason' => $validated['reopen_reason'] ?? null,
        ]);

        return redirect()->route('tasks.show', $task)->with('success', 'Issue changes saved.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'status' => ['required', 'in:not_started,in_progress,waiting_review,needs_revision,approved'],
            'reopen_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($task->status === $validated['status']) {
            return $request->expectsJson()
                ? response()->json(['status' => $task->status, 'message' => 'Issue status is unchanged.'])
                : back()->with('success', 'Issue status is unchanged.');
        }

        if ($task->status === 'approved' && $validated['status'] !== 'approved') {
            if (empty($validated['reopen_reason'])) {
                return response()->json([
                    'message' => 'Enter a reason to reopen this completed issue.',
                    'errors' => ['reopen_reason' => ['A reason is required to reopen a completed issue.']],
                ], 422);
            }
        }

        if ($validated['status'] === 'waiting_review'
            && ! $task->evidences()->where('status', 'submitted')->exists()) {
            return response()->json([
                'message' => 'Submit work evidence before moving this issue to In Review.',
            ], 422);
        }

        if ($validated['status'] === 'approved'
            && ! $task->evidences()->where('status', 'approved')->exists()) {
            return response()->json([
                'message' => 'This issue can only be marked Done after its evidence is approved.',
            ], 422);
        }

        $task->update(['status' => $validated['status']]);

        $statusLabel = [
            'not_started' => 'Todo',
            'in_progress' => 'In Progress',
            'waiting_review' => 'In Review',
            'needs_revision' => 'Needs Revision',
            'approved' => 'Done',
        ][$validated['status']];

        ActivityLog::record('task_status_changed', auth()->user(), 'Issue status changed to '.$statusLabel.': '.$task->title, $task, [
            'status' => $validated['status'],
            'reopen_reason' => $validated['reopen_reason'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $task->id,
                'status' => $task->status,
                'message' => 'Issue status updated.',
            ]);
        }

        return back()->with('success', 'Issue status updated.');
    }
}
