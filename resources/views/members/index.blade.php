<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="app-page-title">{{ $selectedProject ? 'Members' : 'Team members' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $selectedProject ? $selectedProject->name : 'People who share a project with you.' }}</p>
            </div>
            @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                <a href="{{ route('members.create', $selectedProject ? ['project_id' => $selectedProject->id] : []) }}" class="app-button self-start sm:self-auto">Add member</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($selectedProject)
                <nav class="mb-4 flex gap-6 overflow-x-auto border-b border-slate-200" aria-label="Project navigation">
                    <a href="{{ route('projects.show', $selectedProject) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Overview</a>
                    <a href="{{ route('tasks.index', ['project_id' => $selectedProject->id, 'view' => 'list']) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Issues</a>
                    <a href="{{ route('tasks.index', ['project_id' => $selectedProject->id, 'view' => 'board']) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Board</a>
                    <a href="{{ route('activities.index', ['project_id' => $selectedProject->id]) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Activity</a>
                    <a href="{{ route('members.index', ['project_id' => $selectedProject->id]) }}" class="shrink-0 border-b-2 border-blue-600 px-1 pb-3 text-sm font-semibold text-slate-900" aria-current="page">Members</a>
                </nav>
            @endif
            <p class="mb-3 text-sm text-slate-500">{{ $users->total() }} {{ \Illuminate\Support\Str::plural('member', $users->total()) }}</p>
            <div class="app-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Name</th>
                                <th scope="col" class="px-5 py-3">Email</th>
                                <th scope="col" class="px-5 py-3">Role</th>
                                <th scope="col" class="px-5 py-3">Projects</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($users as $user)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-700">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                            <span class="font-medium text-slate-900">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-600">{{ $user->email }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-600">{{ ['administrator' => 'Administrator', 'project_leader' => 'Project lead', 'member' => 'Member'][$user->role] ?? $user->role }}</td>
                                    <td class="px-5 py-3.5 text-sm text-slate-700">
                                        @forelse ($user->projects as $project)
                                            <a href="{{ route('projects.show', $project) }}" class="mr-2 inline-block text-blue-700 hover:text-blue-900">{{ $project->name }}</a>
                                        @empty
                                            <span class="text-slate-500">No project assigned</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center">
                                        <p class="font-medium text-slate-800">No members to display.</p>
                                        @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                                            <a href="{{ route('members.create', $selectedProject ? ['project_id' => $selectedProject->id] : []) }}" class="mt-2 inline-block text-sm font-medium text-blue-700 hover:text-blue-900">Add a member</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($users->hasPages())
                    <div class="border-t border-slate-200 px-5 py-3">{{ $users->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
