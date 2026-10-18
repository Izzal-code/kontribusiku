<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div class="min-w-0">
                <a href="{{ route('projects.index') }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to projects</a>
                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <h1 class="app-page-title">{{ $project->name }}</h1>
                    <span class="text-sm text-slate-500">{{ $project->code }}</span>
                </div>
                <p class="mt-1 text-sm text-slate-500">{{ ['draft' => 'Draft', 'active' => 'Active', 'completed' => 'Completed', 'archived' => 'Archived'][$project->status] ?? $project->status }}@if ($project->end_date) <span class="mx-1">·</span> Due {{ $project->end_date->format('M j, Y') }}@endif</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @can('update', $project)
                    <a href="{{ route('projects.edit', $project) }}" class="app-button-secondary">Edit project</a>
                    <a href="{{ route('members.create', ['project_id' => $project->id]) }}" class="app-button-secondary">Add member</a>
                    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="app-button">New issue</a>
                @endcan
            </div>
        </div>
    </x-slot>

    @php
        $taskCount = $project->tasks->count();
        $approvedCount = $project->tasks->where('status', 'approved')->count();
        $reviewCount = $project->tasks->where('status', 'waiting_review')->count();
    @endphp

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="grid grid-cols-1 gap-px overflow-hidden rounded-xl border border-slate-200 bg-slate-200 sm:grid-cols-3" aria-label="Project summary">
                <div class="bg-white px-5 py-4"><p class="text-sm text-slate-500">Total issues</p><p class="mt-1 text-xl font-semibold text-slate-900">{{ $taskCount }}</p></div>
                <div class="bg-white px-5 py-4"><p class="text-sm text-slate-500">Done</p><p class="mt-1 text-xl font-semibold text-slate-900">{{ $approvedCount }}</p></div>
                <div class="bg-white px-5 py-4"><p class="text-sm text-slate-500">In Review</p><p class="mt-1 text-xl font-semibold text-slate-900">{{ $reviewCount }}</p></div>
            </section>

            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    <section class="app-surface p-5 sm:p-6">
                        <h2 class="app-section-title">About this project</h2>
                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $project->description ?: 'No description has been added.' }}</p>
                        @if ($project->objective)
                            <div class="mt-5 border-l-2 border-blue-600 pl-4">
                                <p class="text-xs font-semibold text-slate-500">OBJECTIVE</p>
                                <p class="mt-1 text-sm leading-6 text-slate-700">{{ $project->objective }}</p>
                            </div>
                        @endif
                    </section>

                    <section class="app-surface overflow-hidden">
                        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                            <div>
                                <h2 class="app-section-title">Project issues</h2>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $taskCount }} {{ \Illuminate\Support\Str::plural('issue', $taskCount) }}</p>
                            </div>
                            <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">Open board</a>
                        </div>
                        @forelse ($project->tasks as $task)
                            <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-3.5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <a href="{{ route('tasks.show', $task) }}" class="font-medium text-slate-900 hover:text-blue-700">{{ $task->title }}</a>
                                    <p class="mt-0.5 text-sm text-slate-500">{{ $task->assignee?->name ?? 'Unassigned' }}@if ($task->due_date) <span class="mx-1">·</span> Due {{ $task->due_date->format('M j') }}@endif</p>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <span class="{{ $task->status === 'needs_revision' ? 'text-amber-700' : ($task->status === 'approved' ? 'text-emerald-700' : 'text-slate-600') }}">{{ ['not_started' => 'Todo', 'in_progress' => 'In Progress', 'waiting_review' => 'In Review', 'needs_revision' => 'Needs Revision', 'approved' => 'Done'][$task->status] ?? $task->status }}</span>
                                    <a href="{{ route('tasks.show', $task) }}" class="font-medium text-blue-700 hover:text-blue-900">Open</a>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-6 text-sm text-slate-500">
                                No issues in this project yet.
                                @can('update', $project)
                                    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="ml-1 font-medium text-blue-700 hover:text-blue-900">Create an issue</a>
                                @endcan
                            </div>
                        @endforelse
                    </section>
                </div>

                <aside class="app-surface h-fit overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <div>
                            <h2 class="app-section-title">Project members</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $project->members->count() }} {{ \Illuminate\Support\Str::plural('member', $project->members->count()) }}</p>
                        </div>
                        @can('update', $project)
                            <a href="{{ route('members.create', ['project_id' => $project->id]) }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">Add</a>
                        @endcan
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($project->members as $member)
                            <div class="flex items-center gap-3 px-5 py-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-700">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $member->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $member->email }}</p>
                                </div>
                                <span class="shrink-0 text-xs text-slate-500">{{ $member->pivot?->role_in_project === 'leader' ? 'Lead' : 'Member' }}</span>
                            </div>
                        @empty
                            <p class="px-5 py-5 text-sm text-slate-500">No members yet.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
