<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-blue-700">Team log</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Activity</h1>
            <p class="mt-1 text-sm text-slate-500">A history of changes to your account and accessible projects.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1440px] px-4 pt-5 sm:px-6 lg:px-8">
        <section class="app-surface overflow-hidden" aria-label="Activity history">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="app-section-title">Recent history</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Most recent activity appears first.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Back to dashboard</a>
            </div>

            <div class="divide-y divide-slate-100 px-5">
                @forelse ($activities as $activity)
                    @php
                        $subject = $activity->subject;
                        $activityUrl = $subject instanceof \App\Models\Task
                            ? route('tasks.show', $subject)
                            : ($subject instanceof \App\Models\Project
                                ? route('projects.show', $subject)
                                : ($subject instanceof \App\Models\WorkEvidence ? route('tasks.show', $subject->task_id) : null));
                        $subjectLabel = $subject instanceof \App\Models\Task
                            ? $subject->title
                            : ($subject instanceof \App\Models\Project
                                ? $subject->name
                                : ($subject instanceof \App\Models\WorkEvidence ? $subject->title : null));
                        $activitySummary = $activity->summary === 'Demo project seeded for KontribusiKu'
                            ? 'Demo project data prepared for KontribusiKu'
                            : $activity->summary;
                    @endphp
                    <article class="flex gap-3 py-4">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm leading-6 text-slate-800">{{ $activitySummary }}</p>
                            @if ($subjectLabel)
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Related:
                                    @if ($activityUrl)<a href="{{ $activityUrl }}" class="font-medium text-blue-700 hover:text-blue-900">@endif
                                        {{ $subjectLabel }}
                                    @if ($activityUrl)</a>@endif
                                </p>
                            @endif
                            <p class="mt-1 text-xs text-slate-500">{{ $activity->user?->name ?? 'System' }} <span class="mx-1">·</span> {{ $activity->created_at->locale('en')->diffForHumans() }}</p>
                        </div>
                    </article>
                @empty
                    <p class="py-10 text-center text-sm text-slate-500">There is no activity in your account or accessible projects yet.</p>
                @endforelse
            </div>

            @if ($activities->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $activities->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
