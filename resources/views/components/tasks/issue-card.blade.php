@php
    $currentLane = match ($task->status) {
        'not_started' => 'todo',
        'waiting_review' => 'in_review',
        'approved' => 'done',
        default => 'in_progress',
    };
    $statusOptions = [
        'not_started' => 'Todo',
        'in_progress' => 'In Progress',
        'needs_revision' => 'Needs Revision',
        'waiting_review' => 'In Review',
        'approved' => 'Done',
    ];
    $priorityLabels = ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'];
@endphp

<article
    class="issue-card rounded-md border border-slate-200 bg-white px-3 py-3 transition-colors hover:border-slate-300"
    data-task-card
    data-task-id="{{ $task->id }}"
    data-status="{{ $task->status }}"
    data-lane="{{ $currentLane }}"
    data-status-url="{{ route('tasks.updateStatus', $task) }}"
    data-task-title="{{ $task->title }}"
>
    <div class="flex items-start gap-2">
        <button type="button" class="task-drag-handle mt-0.5 rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Drag issue #{{ $task->id }}" title="Drag to move">
            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><circle cx="5" cy="3" r="1"/><circle cx="11" cy="3" r="1"/><circle cx="5" cy="8" r="1"/><circle cx="11" cy="8" r="1"/><circle cx="5" cy="13" r="1"/><circle cx="11" cy="13" r="1"/></svg>
        </button>
        <div class="min-w-0 flex-1">
            <a href="{{ route('tasks.show', $task) }}" class="block text-[13px] font-semibold leading-5 text-slate-900 hover:text-blue-700">
                #{{ $task->id }} {{ $task->title }}
            </a>
            <p class="mt-1 truncate text-[11px] text-slate-500">{{ $task->project->name }}</p>
        </div>
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-1.5 pl-7">
        @if ($task->label)
            <span class="rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] font-medium text-blue-800">{{ $task->label }}</span>
        @endif
        <span class="rounded-full border border-slate-200 px-2 py-0.5 text-[10px] font-medium text-slate-600">{{ $priorityLabels[$task->priority] ?? ucfirst($task->priority) }}</span>
        @if ($task->status === 'needs_revision')
            <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-medium text-amber-800">Needs revision</span>
        @endif
    </div>

    <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-100 pt-2.5 pl-7">
        <div class="flex min-w-0 items-center gap-2 text-[11px] text-slate-500">
            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[9px] font-semibold text-slate-700" aria-hidden="true">{{ $task->assignee ? strtoupper(substr($task->assignee->name, 0, 1)) : '?' }}</span>
            <span class="truncate">{{ $task->assignee?->name ?? 'Unassigned' }}</span>
            @if ($task->due_date)
                <span class="shrink-0">· {{ $task->due_date->format('M j') }}</span>
            @endif
            @if ($task->evidences_count > 0)
                <span class="inline-flex shrink-0 items-center gap-1" title="{{ $task->evidences_count }} evidence submission(s)">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3.5 1h6l3 3v10.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5V1.5a.5.5 0 0 1 .5-.5Zm5.5 1v3h3"/><path d="M5 8h6v1H5zm0 2.5h6v1H5z"/></svg>
                    {{ $task->evidences_count }}
                </span>
            @endif
        </div>
        @can('update', $task)
            <label class="sr-only" for="issue-status-{{ $task->id }}">Change status for issue #{{ $task->id }}</label>
            <select id="issue-status-{{ $task->id }}" class="max-w-[7.5rem] rounded border-slate-200 py-1 pl-2 pr-6 text-[10px] text-slate-600 focus:border-blue-500 focus:ring-blue-500" data-status-control aria-label="Change status for issue #{{ $task->id }}">
                @foreach ($statusOptions as $value => $optionLabel)
                    <option value="{{ $value }}" @selected($task->status === $value)>{{ $optionLabel }}</option>
                @endforeach
            </select>
        @endcan
    </div>
</article>
