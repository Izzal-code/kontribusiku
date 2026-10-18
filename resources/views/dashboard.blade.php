<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-blue-700">Team workspace</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Track project progress, deadlines, and team work.</p>
            </div>
            @if (Auth::user()->isAdministrator() || Auth::user()->isProjectLeader())
                <a href="{{ route('projects.create') }}" class="app-button self-start sm:self-auto">New project</a>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1440px] px-4 pt-5 sm:px-6 lg:px-8">
        @php
            $statusLabels = [
                'not_started' => 'Todo',
                'in_progress' => 'In Progress',
                'waiting_review' => 'In Review',
                'needs_revision' => 'Needs Revision',
                'approved' => 'Done',
            ];
            $statCards = [
                ['label' => 'Active projects', 'value' => $stats['active_projects'] ?? 0, 'detail' => ($stats['total_projects'] ?? 0).' accessible projects', 'color' => 'text-blue-700', 'bg' => 'bg-blue-50', 'icon' => 'M3 7.5h7l2 2H21v10H3zM3 7.5V5h7l2 2'],
                ['label' => 'Total issues', 'value' => $stats['total_tasks'] ?? 0, 'detail' => 'Across accessible projects', 'color' => 'text-violet-700', 'bg' => 'bg-violet-50', 'icon' => 'M8 5h12M8 12h12M8 19h12M3.5 5h.01M3.5 12h.01M3.5 19h.01'],
                ['label' => 'Awaiting review', 'value' => $stats['waiting_review'] ?? 0, 'detail' => 'Issues ready for review', 'color' => 'text-amber-700', 'bg' => 'bg-amber-50', 'icon' => 'M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                ['label' => 'Approved issues', 'value' => $stats['approved'] ?? 0, 'detail' => 'Work approved', 'color' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'icon' => 'm5 12 4 4L19 6'],
            ];
        @endphp

        <section class="overflow-hidden rounded-lg border border-blue-100 bg-[#EFF6FF]" aria-label="Welcome">
            <div class="flex items-center justify-between gap-6 px-5 py-5 sm:px-7 sm:py-6">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-[0.1em] text-blue-700">Project workspace</p>
                    <h2 class="mt-1.5 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Welcome back, {{ Auth::user()->name }}</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Here is a snapshot of the projects and contributions to keep an eye on today.</p>
                </div>
                <div class="hidden shrink-0 items-center gap-3 rounded-md border border-blue-100 bg-white/80 px-4 py-3 sm:flex" aria-hidden="true">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-blue-100 text-blue-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M8 5h11a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/><path d="M9 3h6M10 11l1.5 1.5L15 9M10 17h6M3 8v12a2 2 0 0 0 2 2"/></svg>
                    </span>
                    <span class="text-xs leading-5 text-slate-600"><span class="block font-semibold text-slate-800">Work stays visible</span>Clear progress for the team.</span>
                </div>
            </div>
        </section>

        <section class="mt-4 grid grid-cols-1 gap-3 min-[480px]:grid-cols-2 xl:grid-cols-4" aria-label="Project statistics">
            @foreach ($statCards as $card)
                <article class="flex min-h-[104px] items-center gap-4 rounded-lg border border-slate-200 bg-white px-4 py-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md {{ $card['bg'] }} {{ $card['color'] }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $card['icon'] }}"/></svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-0.5 text-2xl font-semibold leading-7 tabular-nums text-slate-900">{{ $card['value'] }}</p>
                        <p class="mt-1 truncate text-[11px] text-slate-500">{{ $card['detail'] }}</p>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="mt-5 grid grid-cols-1 gap-4 xl:grid-cols-5">
            <section class="app-surface overflow-hidden xl:col-span-3" aria-labelledby="progress-title">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-blue-50 text-blue-700">
                            <svg class="h-[17px] w-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5M4 19h17M8 16v-4M13 16V8M18 16v-7"/></svg>
                        </span>
                        <div>
                            <h2 id="progress-title" class="app-section-title">Project progress</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Approved issues compared with all issues</p>
                        </div>
                    </div>
                    <a href="{{ route('projects.index') }}" class="shrink-0 text-xs font-semibold text-blue-700 hover:text-blue-900">All projects <span aria-hidden="true">→</span></a>
                </div>
                <div class="px-5 py-2">
                    @forelse ($visibleProjects->take(5) as $project)
                        @php
                            $projectProgress = $project->tasks_count > 0 ? (int) round(($project->approved_tasks_count / $project->tasks_count) * 100) : 0;
                        @endphp
                        <a href="{{ route('projects.show', $project) }}" class="block border-b border-slate-100 py-3.5 last:border-b-0 hover:bg-slate-50/70">
                            <div class="flex items-baseline justify-between gap-4">
                                <span class="truncate text-sm font-medium text-slate-800">{{ $project->name }}</span>
                                <span class="shrink-0 text-xs tabular-nums text-slate-600">{{ $projectProgress }}%</span>
                            </div>
                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="Progress {{ $project->name }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $projectProgress }}">
                                <div class="h-full rounded-full bg-blue-600 transition-[width]" style="width: {{ $projectProgress }}%"></div>
                            </div>
                            <p class="mt-1.5 text-[11px] text-slate-500">{{ $project->approved_tasks_count }} of {{ $project->tasks_count }} issues approved</p>
                        </a>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">No projects are available to display.</p>
                    @endforelse
                </div>
                <p class="border-t border-slate-100 px-5 py-2.5 text-[11px] text-slate-500">Current progress summary; historical data is not available yet.</p>
            </section>

            <section class="app-surface overflow-hidden xl:col-span-2" aria-labelledby="deadlines-title">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 id="deadlines-title" class="app-section-title">Upcoming deadlines</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Nearest due dates for open issues</p>
                    </div>
                    <a href="{{ route('tasks.index') }}" class="shrink-0 text-xs font-semibold text-blue-700 hover:text-blue-900">All issues <span aria-hidden="true">→</span></a>
                </div>
                <div class="divide-y divide-slate-100 px-5">
                    @forelse ($tasks as $task)
                        @php
                            $isOverdue = $task->due_date->isBefore(today());
                            $daysRemaining = today()->diffInDays($task->due_date);
                        @endphp
                        <a href="{{ route('tasks.show', $task) }}" class="block py-3.5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="min-w-0 text-sm font-medium leading-5 text-slate-800 hover:text-blue-700">{{ $task->title }}</span>
                                <span @class([
                                    'shrink-0 text-[11px] font-medium',
                                    'text-red-700' => $isOverdue,
                                    'text-amber-700' => ! $isOverdue && $daysRemaining <= 3,
                                    'text-slate-500' => ! $isOverdue && $daysRemaining > 3,
                                ])>
                                    @if ($isOverdue) {{ $daysRemaining }} days overdue
                                    @elseif ($daysRemaining === 0) Due today
                                    @else Due in {{ $daysRemaining }} days
                                    @endif
                                </span>
                            </div>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $task->project->name }} <span class="mx-1 text-slate-300">·</span> {{ $task->assignee->name ?? 'Unassigned' }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">Due {{ $task->due_date->format('M j, Y') }} <span class="mx-1 text-slate-300">·</span> {{ $statusLabels[$task->status] ?? $task->status }}</p>
                        </a>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">No open issues have a due date.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-5">
            <section id="activities" class="app-surface overflow-hidden xl:col-span-3" aria-labelledby="activities-title">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 id="activities-title" class="app-section-title">Recent activity</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Updates from your account and accessible projects</p>
                    </div>
                    <a href="{{ route('activities.index') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900">View activity history</a>
                </div>
                <div class="divide-y divide-slate-100 px-5">
                    @forelse ($activity as $item)
                        @php
                            $subject = $item->subject;
                            $activityUrl = $subject instanceof \App\Models\Task
                                ? route('tasks.show', $subject)
                                : ($subject instanceof \App\Models\Project ? route('projects.show', $subject) : null);
                            $activitySummary = $item->summary === 'Demo project seeded for KontribusiKu'
                                ? 'Demo project data prepared for KontribusiKu'
                                : $item->summary;
                        @endphp
                        <div class="relative flex gap-3 py-3.5">
                            <span class="relative mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm leading-5 text-slate-700">
                                    @if ($activityUrl)<a href="{{ $activityUrl }}" class="hover:text-blue-700">@endif
                                        {{ $activitySummary }}
                                    @if ($activityUrl)</a>@endif
                                </p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ $item->user?->name ?? 'System' }} <span class="mx-1">·</span> {{ $item->created_at->locale('en')->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">There is no recent activity in your accessible projects.</p>
                    @endforelse
                </div>
            </section>

            <section class="app-surface overflow-hidden xl:col-span-2" aria-labelledby="contributions-title">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 id="contributions-title" class="app-section-title">Team contributions</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Number of approved issues</p>
                </div>
                <div class="px-5 py-1">
                    @forelse ($contributions as $contribution)
                        @php
                            $maxApproved = max(1, (int) $contributions->max('approved_tasks_count'));
                            $barWidth = (int) round(($contribution->approved_tasks_count / $maxApproved) * 100);
                        @endphp
                        <div class="border-b border-slate-100 py-3.5 last:border-b-0">
                            <div class="flex items-center justify-between gap-3">
                                <span class="truncate text-sm font-medium text-slate-700">{{ $contribution->assignee->name }}</span>
                                <span class="shrink-0 text-xs font-semibold tabular-nums text-slate-700">{{ $contribution->approved_tasks_count }}</span>
                            </div>
                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $contribution->approved_tasks_count }} approved issues for {{ $contribution->assignee->name }}">
                                <div class="h-full rounded-full bg-blue-600" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">No issues have been approved yet.</p>
                    @endforelse
                </div>
                <div class="border-t border-slate-100 px-5 py-3">
                    <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900">View report details <span aria-hidden="true">→</span></a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
