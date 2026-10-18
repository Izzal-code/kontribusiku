<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="app-page-title">Projects</h1>
                <p class="mt-1 text-sm text-slate-500">Manage project workspaces and the teams involved.</p>
            </div>
            @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                <a href="{{ route('projects.create') }}" class="app-button self-start sm:self-auto">New project</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-3 flex items-center justify-between text-sm text-slate-500">
                <p>{{ $projects->total() }} {{ \Illuminate\Support\Str::plural('project', $projects->total()) }}</p>
            </div>
            <div class="app-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Project</th>
                                <th scope="col" class="px-5 py-3">Lead</th>
                                <th scope="col" class="px-5 py-3">Members</th>
                                <th scope="col" class="px-5 py-3">Status</th>
                                <th scope="col" class="px-5 py-3">Due date</th>
                                <th scope="col" class="px-5 py-3 text-right"> </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($projects as $project)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <a href="{{ route('projects.show', $project) }}" class="font-semibold text-slate-900 hover:text-blue-700">{{ $project->name }}</a>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $project->code }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-700">{{ $project->leader?->name ?? 'Not assigned' }}</td>
                                    <td class="px-5 py-3.5 text-sm text-slate-700">{{ $project->members_count ?? $project->members->count() }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-700">{{ ['draft' => 'Draft', 'active' => 'Active', 'completed' => 'Completed', 'archived' => 'Archived'][$project->status] ?? $project->status }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-600">{{ $project->end_date?->format('M j, Y') ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                        <a href="{{ route('projects.show', $project) }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">Open</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center">
                                        <p class="font-medium text-slate-800">No projects yet.</p>
                                        @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                                            <a href="{{ route('projects.create') }}" class="mt-2 inline-block text-sm font-medium text-blue-700 hover:text-blue-900">Create your first project</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($projects->hasPages())
                    <div class="border-t border-slate-200 px-5 py-3">{{ $projects->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
