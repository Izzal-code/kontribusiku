<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $projects = Project::query()
            ->with(['leader', 'members'])
            ->when(! $user->isAdministrator(), function ($query) use ($user) {
                $query->where(function ($projectQuery) use ($user) {
                    $projectQuery->where('leader_id', $user->id)
                        ->orWhereHas('members', fn ($memberQuery) => $memberQuery->where('users.id', $user->id));
                });
            })
            ->latest()
            ->paginate(8);

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        abort_unless(
            auth()->user()->isAdministrator() || auth()->user()->isProjectLeader(),
            403,
            'Only administrators and project leads can create projects.'
        );

        $members = User::query()
            ->where('id', '!=', auth()->id())
            ->when(! auth()->user()->isAdministrator(), fn ($query) => $query->where('role', User::ROLE_MEMBER))
            ->orderBy('name')
            ->get();

        return view('projects.create', compact('members'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->isAdministrator() || $request->user()->isProjectLeader(),
            403,
            'Only administrators and project leads can create projects.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:projects,code'],
            'description' => ['nullable', 'string'],
            'objective' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,active,completed,archived'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer', 'exists:users,id'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'objective' => $validated['objective'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'],
            'leader_id' => auth()->id(),
        ]);

        $project->members()->attach(auth()->id(), ['role_in_project' => 'leader', 'joined_at' => now()]);

        foreach ($validated['members'] ?? [] as $memberId) {
            $project->members()->syncWithoutDetaching([
                $memberId => ['role_in_project' => 'member', 'joined_at' => now()],
            ]);
        }

        ActivityLog::record('project_created', auth()->user(), 'Project created: '.$project->name, $project, ['code' => $project->code]);

        return redirect()->route('projects.show', $project)->with('success', 'Project created.');
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        $project->load(['leader', 'members', 'tasks.assignee', 'tasks.evidences.user']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        $members = User::query()
            ->where('id', '!=', auth()->id())
            ->when(! auth()->user()->isAdministrator(), fn ($query) => $query->where('role', User::ROLE_MEMBER))
            ->orderBy('name')
            ->get();

        return view('projects.edit', compact('project', 'members'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:projects,code,'.$project->id],
            'description' => ['nullable', 'string'],
            'objective' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,active,completed,archived'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer', 'exists:users,id'],
        ]);

        $project->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'objective' => $validated['objective'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'],
        ]);

        $memberIds = [$project->leader_id];
        foreach ($validated['members'] ?? [] as $memberId) {
            $memberIds[] = $memberId;
        }

        $project->members()->detach();
        $project->members()->attach($project->leader_id, ['role_in_project' => 'leader', 'joined_at' => now()]);

        foreach (array_unique($memberIds) as $memberId) {
            if ((int) $memberId === (int) $project->leader_id) {
                continue;
            }

            $project->members()->syncWithoutDetaching([
                $memberId => ['role_in_project' => 'member', 'joined_at' => now()],
            ]);
        }

        ActivityLog::record('project_updated', auth()->user(), 'Project updated: '.$project->name, $project, ['code' => $project->code]);

        return redirect()->route('projects.show', $project)->with('success', 'Project changes saved.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        ActivityLog::record('project_deleted', auth()->user(), 'Project deleted: '.$project->name, $project, ['code' => $project->code]);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
}
