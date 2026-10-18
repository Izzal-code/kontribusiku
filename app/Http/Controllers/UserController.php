<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = auth()->user();
        $selectedProject = null;
        if ($request->filled('project_id')) {
            $selectedProject = Project::findOrFail($request->integer('project_id'));
            $this->authorize('view', $selectedProject);
        }

        $users = User::query()
            ->with('projects')
            ->when($selectedProject, function ($query) use ($selectedProject) {
                $query->where(function ($userQuery) use ($selectedProject) {
                    $userQuery->whereKey($selectedProject->leader_id)
                        ->orWhereHas('projects', fn ($projectQuery) => $projectQuery->whereKey($selectedProject->id));
                });
            })
            ->when(! $currentUser->isAdministrator(), function ($query) use ($currentUser) {
                $query->where(function ($userQuery) use ($currentUser) {
                    $userQuery->whereKey($currentUser->id)
                        ->orWhereHas('projects', function ($projectQuery) use ($currentUser) {
                            $projectQuery->where('leader_id', $currentUser->id)
                                ->orWhereHas('members', fn ($memberQuery) => $memberQuery->where('users.id', $currentUser->id));
                        });
                });
            })
            ->orderBy('name')
            ->paginate(12);

        return view('members.index', compact('users', 'selectedProject'));
    }

    public function create(Request $request): View
    {
        abort_unless(
            $request->user()->isAdministrator() || $request->user()->isProjectLeader(),
            403,
            'Only administrators and project leads can add members.'
        );

        $selectedProjectId = $request->query('project_id');

        $projects = Project::query()
            ->when(! $request->user()->isAdministrator(), function ($query) use ($request) {
                $query->where('leader_id', $request->user()->id);
            })
            ->orderBy('name')
            ->get();

        return view('members.create', compact('projects', 'selectedProjectId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = $request->user();
        abort_unless(
            $currentUser->isAdministrator() || $currentUser->isProjectLeader(),
            403,
            'Only administrators and project leads can add members.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:'.implode(',', [User::ROLE_ADMINISTRATOR, User::ROLE_PROJECT_LEADER, User::ROLE_MEMBER])],
            'project_id' => [$currentUser->isProjectLeader() ? 'required' : 'nullable', 'integer', 'exists:projects,id'],
        ]);

        if (! $currentUser->isAdministrator() && $validated['role'] !== User::ROLE_MEMBER) {
            abort(403, 'Project leads can only create member accounts.');
        }

        $project = null;
        if (! empty($validated['project_id'])) {
            $project = Project::findOrFail($validated['project_id']);
            if (! $currentUser->isAdministrator() && (int) $project->leader_id !== (int) $currentUser->id) {
                abort(403, 'You can only add members to projects you lead.');
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        if ($project) {
            $project->members()->syncWithoutDetaching([
                $user->id => ['role_in_project' => 'member', 'joined_at' => now()],
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Member account created.');
    }
}
