<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div class="min-w-0">
                @if ($selectedProject)
                    <a href="{{ route('projects.show', $selectedProject) }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">{{ $selectedProject->name }} <span aria-hidden="true">/</span> Overview</a>
                @else
                    <p class="text-xs font-medium text-slate-500">Workspace <span aria-hidden="true">/</span> All projects</p>
                @endif
                <div class="mt-1 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Issues</h1>
                    <span class="text-sm text-slate-500">{{ $resultCount }} {{ \Illuminate\Support\Str::plural('issue', $resultCount) }}</span>
                </div>
                <p class="mt-1 text-sm text-slate-500">Track work, review, and delivery across your projects.</p>
            </div>
            @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                <a href="{{ route('tasks.create', $selectedProject ? ['project_id' => $selectedProject->id] : []) }}" class="app-button self-start sm:self-auto">New issue</a>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1440px] px-4 pt-5 sm:px-6 lg:px-8">
        @if ($selectedProject)
            <nav class="mb-4 flex gap-6 overflow-x-auto border-b border-slate-200" aria-label="Project navigation">
                <a href="{{ route('projects.show', $selectedProject) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Overview</a>
                <a href="{{ route('tasks.index', ['project_id' => $selectedProject->id, 'view' => 'list']) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Issues</a>
                <a href="{{ route('tasks.index', array_merge(request()->query(), ['project_id' => $selectedProject->id, 'view' => 'board'])) }}" class="shrink-0 border-b-2 border-blue-600 px-1 pb-3 text-sm font-semibold text-slate-900" aria-current="page">Board</a>
                <a href="{{ route('activities.index', ['project_id' => $selectedProject->id]) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Activity</a>
                <a href="{{ route('members.index', ['project_id' => $selectedProject->id]) }}" class="shrink-0 border-b-2 border-transparent px-1 pb-3 text-sm text-slate-500 hover:border-slate-300 hover:text-slate-800">Members</a>
            </nav>
        @endif

        <div class="mb-4 flex items-center justify-between gap-3">
            <div class="flex rounded-md border border-slate-200 bg-white p-0.5" aria-label="Issue view">
                <a href="{{ route('tasks.index', array_merge(request()->query(), ['view' => 'board'])) }}" @class(['rounded px-3 py-1.5 text-xs font-medium', 'bg-slate-100 text-slate-900' => $viewMode === 'board', 'text-slate-500 hover:text-slate-800' => $viewMode !== 'board']) @if ($viewMode === 'board') aria-current="page" @endif>Board</a>
                <a href="{{ route('tasks.index', array_merge(request()->query(), ['view' => 'list'])) }}" @class(['rounded px-3 py-1.5 text-xs font-medium', 'bg-slate-100 text-slate-900' => $viewMode === 'list', 'text-slate-500 hover:text-slate-800' => $viewMode !== 'list']) @if ($viewMode === 'list') aria-current="page" @endif>List</a>
            </div>
            <span class="hidden text-xs text-slate-500 sm:block">Drag an issue to update its status</span>
        </div>

        <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 rounded-lg border border-slate-200 bg-white p-3">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-6">
                <label class="xl:col-span-2">
                    <span class="sr-only">Search issues by title or number</span>
                    <input type="search" name="search" value="{{ request('search') }}" class="app-field py-2 text-sm" placeholder="Search issues by title or #number">
                </label>
                <label>
                    <span class="sr-only">Filter by project</span>
                    <select name="project_id" class="app-field py-2 text-sm" aria-label="Filter by project">
                        <option value="">All projects</option>
                        @foreach ($projectOptions as $project)
                            <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span class="sr-only">Filter by status</span>
                    <select name="status" class="app-field py-2 text-sm" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        @foreach (['not_started' => 'Todo', 'in_progress' => 'In Progress', 'needs_revision' => 'Needs Revision', 'waiting_review' => 'In Review', 'approved' => 'Done'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span class="sr-only">Filter by assignee</span>
                    <select name="assignee_id" class="app-field py-2 text-sm" aria-label="Filter by assignee">
                        <option value="">Any assignee</option>
                        @foreach ($assignees as $assignee)
                            <option value="{{ $assignee->id }}" @selected(request('assignee_id') == $assignee->id)>{{ $assignee->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span class="sr-only">Filter by label</span>
                    <select name="label" class="app-field py-2 text-sm" aria-label="Filter by label">
                        <option value="">Any label</option>
                        @foreach ($labels as $labelOption)
                            <option value="{{ $labelOption }}" @selected(request('label') === $labelOption)>{{ $labelOption }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <button type="submit" class="app-button py-2 text-xs">Apply filters</button>
                @if (request()->hasAny(['search', 'project_id', 'status', 'priority', 'assignee_id', 'label']))
                    <a href="{{ route('tasks.index', ['view' => $viewMode]) }}" class="text-xs font-medium text-slate-600 hover:text-slate-900">Clear filters</a>
                @endif
                <span class="ml-auto text-xs text-slate-500">{{ $resultCount }} matching {{ \Illuminate\Support\Str::plural('issue', $resultCount) }}</span>
            </div>
        </form>

        @if ($viewMode === 'board')
            @php
                $columns = [
                    ['key' => 'todo', 'title' => 'Todo', 'statuses' => ['not_started']],
                    ['key' => 'in_progress', 'title' => 'In Progress', 'statuses' => ['in_progress', 'needs_revision']],
                    ['key' => 'in_review', 'title' => 'In Review', 'statuses' => ['waiting_review']],
                    ['key' => 'done', 'title' => 'Done', 'statuses' => ['approved']],
                ];
            @endphp
            <section data-task-board class="overflow-x-auto pb-4" aria-label="Issue board">
                <div class="grid min-w-[1120px] grid-cols-4 items-start gap-3">
                    @foreach ($columns as $column)
                        @php $columnTasks = $tasks->whereIn('status', $column['statuses']); @endphp
                        <section class="issue-column flex min-h-[26rem] flex-col rounded-lg border border-slate-200 bg-slate-50/80" data-lane="{{ $column['key'] }}" aria-labelledby="column-title-{{ $column['key'] }}">
                            <header class="flex items-center justify-between border-b border-slate-200 px-3.5 py-3">
                                <h2 id="column-title-{{ $column['key'] }}" class="flex items-center gap-2 text-[13px] font-semibold text-slate-800">
                                    <span class="h-2 w-2 rounded-full {{ ['todo' => 'bg-slate-400', 'in_progress' => 'bg-blue-500', 'in_review' => 'bg-violet-500', 'done' => 'bg-emerald-600'][$column['key']] }}"></span>
                                    {{ $column['title'] }}
                                    <span data-column-count class="rounded-full bg-slate-200 px-1.5 py-0.5 text-[10px] font-medium tabular-nums text-slate-600">{{ $columnTasks->count() }}</span>
                                </h2>
                                @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                                    <a href="{{ route('tasks.create', $selectedProject ? ['project_id' => $selectedProject->id] : []) }}" class="rounded p-1 text-slate-500 hover:bg-white hover:text-slate-900" aria-label="Add issue to {{ $column['title'] }}" title="New issue">
                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 2a.75.75 0 0 1 .75.75v4.5h4.5a.75.75 0 0 1 0 1.5h-4.5v4.5a.75.75 0 0 1-1.5 0v-4.5h-4.5a.75.75 0 0 1 0-1.5h4.5v-4.5A.75.75 0 0 1 8 2Z"/></svg>
                                    </a>
                                @endif
                            </header>
                            <div class="issue-list flex flex-1 flex-col gap-2 p-2.5" data-task-list data-lane="{{ $column['key'] }}" aria-label="{{ $column['title'] }} issues">
                                @foreach ($columnTasks as $task)
                                    <x-tasks.issue-card :task="$task" />
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
                <p class="mt-2 text-center text-xs text-slate-500 sm:hidden">Swipe horizontally to view all columns.</p>
                <div class="sr-only" role="status" aria-live="polite" data-board-announcement></div>
                <div class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800" role="status" aria-live="polite" data-board-toast></div>
            </section>
        @else
            <div class="app-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500">
                            <tr><th scope="col" class="px-5 py-3">Issue</th><th scope="col" class="px-5 py-3">Project</th><th scope="col" class="px-5 py-3">Assignee</th><th scope="col" class="px-5 py-3">Label</th><th scope="col" class="px-5 py-3">Status</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($tasks as $task)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="min-w-56 px-5 py-3.5"><a href="{{ route('tasks.show', $task) }}" class="font-semibold text-slate-900 hover:text-blue-700">#{{ $task->id }} {{ $task->title }}</a>@if ($task->due_date)<p class="mt-0.5 text-xs text-slate-500">Due {{ $task->due_date->format('M j, Y') }}</p>@endif</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-700">{{ $task->project->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-700">{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-700">{{ $task->label ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm text-slate-600">{{ ['not_started' => 'Todo', 'in_progress' => 'In Progress', 'waiting_review' => 'In Review', 'needs_revision' => 'Needs Revision', 'approved' => 'Done'][$task->status] ?? $task->status }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-10 text-center"><p class="font-medium text-slate-800">No issues match these filters.</p><p class="mt-1 text-sm text-slate-500">Try another search or filter.</p></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($tasks->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $tasks->links() }}</div>@endif
            </div>
        @endif
    </div>
</x-app-layout>
