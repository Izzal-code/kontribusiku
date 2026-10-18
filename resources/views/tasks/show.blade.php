<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div class="min-w-0">
                <a href="{{ route('tasks.index', ['project_id' => $task->project_id]) }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to issues</a>
                <h1 class="app-page-title mt-2">{{ $task->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $task->project->name ?? 'No project' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}" class="app-button-secondary">Edit issue</a>
                @endcan
                <a href="{{ route('evidence.create', $task) }}" class="app-button">Submit evidence</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    <section class="app-surface p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="app-section-title">Issue details</h2>
                            <span class="text-sm font-medium {{ $task->status === 'needs_revision' ? 'text-amber-700' : ($task->status === 'approved' ? 'text-emerald-700' : 'text-slate-600') }}">{{ ['not_started' => 'Todo', 'in_progress' => 'In Progress', 'waiting_review' => 'In Review', 'needs_revision' => 'Needs Revision', 'approved' => 'Done'][$task->status] ?? $task->status }}</span>
                        </div>
                        @if ($task->label)<p class="mt-3"><span class="rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-800">{{ $task->label }}</span></p>@endif
                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $task->description ?: 'No description has been added.' }}</p>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <h3 class="text-sm font-semibold text-slate-700">Completion criteria</h3>
                            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $task->completion_criteria ?: 'No completion criteria have been set.' }}</p>
                        </div>
                    </section>

                    <section class="app-surface overflow-hidden">
                        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                            <div>
                                <h2 class="app-section-title">Work evidence</h2>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $task->evidences->count() }} submissions</p>
                            </div>
                            <a href="{{ route('evidence.create', $task) }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">Submit evidence</a>
                        </div>
                        @forelse ($task->evidences as $evidence)
                            <article class="border-b border-slate-100 px-5 py-5 last:border-b-0">
                                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                    <div>
                                        <h3 class="font-semibold text-slate-900">{{ $evidence->title }}</h3>
                                        <p class="mt-1 text-xs text-slate-500">{{ $evidence->user?->name ?? 'User' }} <span class="mx-1">·</span> Version {{ $evidence->version }} <span class="mx-1">·</span> {{ ['submitted' => 'Submitted', 'approved' => 'Approved', 'rejected' => 'Needs revision'][$evidence->status] ?? $evidence->status }}</p>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ ['document' => 'Document', 'image' => 'Image', 'code' => 'Code', 'repository' => 'Repository', 'link' => 'Link', 'note' => 'Note'][$evidence->evidence_type] ?? $evidence->evidence_type }}</span>
                                </div>

                                @if ($evidence->description)
                                    <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $evidence->description }}</p>
                                @endif

                                <div class="mt-3 flex flex-wrap gap-4 text-sm">
                                    @if ($evidence->file_path)
                                        <a href="{{ route('evidence.download', $evidence) }}" class="font-medium text-blue-700 hover:text-blue-900">Download file</a>
                                    @endif
                                    @if ($evidence->external_url)
                                        <a href="{{ $evidence->external_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-blue-700 hover:text-blue-900">Open work link <span aria-hidden="true">↗</span></a>
                                    @endif
                                </div>

                                @if ($evidence->reviews->isNotEmpty())
                                    <div class="mt-4 border-l-2 border-slate-200 pl-4">
                                        <h4 class="text-xs font-semibold text-slate-600">Review history</h4>
                                        <div class="mt-2 space-y-3">
                                            @foreach ($evidence->reviews as $review)
                                                <div>
                                                    <p class="text-sm text-slate-700">{{ $review->comment }}</p>
                                                    <p class="mt-1 text-xs text-slate-500">{{ $review->reviewer?->name ?? 'Reviewer' }} <span class="mx-1">·</span> {{ $review->decision === 'approved' ? 'Approved' : 'Needs revision' }}@if ($review->reviewed_at) <span class="mx-1">·</span> {{ $review->reviewed_at->format('M j, Y, H:i') }}@endif</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @can('review', $evidence)
                                    @if ($evidence->status === 'submitted')
                                        <form action="{{ route('evidence.review', $evidence) }}" method="POST" class="mt-5 border-t border-slate-100 pt-4">
                                            @csrf
                                            <h4 class="text-sm font-semibold text-slate-800">Review this submission</h4>
                                            <label class="mt-3 block">
                                                <span class="app-label mb-1">Review comment</span>
                                                <textarea name="comment" rows="3" required class="app-field" placeholder="Summarize the review or explain what needs to change.">{{ old('comment') }}</textarea>
                                                @error('comment') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                                            </label>
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                <button type="submit" name="decision" value="approved" class="rounded-md bg-emerald-700 px-3.5 py-2 text-sm font-medium text-white hover:bg-emerald-800">Approve work</button>
                                                <button type="submit" name="decision" value="needs_revision" class="app-button-secondary">Request changes</button>
                                            </div>
                                        </form>
                                    @endif
                                @endcan
                            </article>
                        @empty
                            <div class="px-5 py-7">
                                <p class="font-medium text-slate-800">No work evidence yet.</p>
                                <p class="mt-1 text-sm text-slate-500">Submit a file or link to your work for review.</p>
                                <a href="{{ route('evidence.create', $task) }}" class="mt-3 inline-flex text-sm font-medium text-blue-700 hover:text-blue-900">Submit evidence</a>
                            </div>
                        @endforelse
                    </section>
                </div>

                <aside class="space-y-6">
                    <section class="app-surface overflow-hidden">
                        <h2 class="border-b border-slate-200 px-5 py-4 app-section-title">Details</h2>
                        <dl class="divide-y divide-slate-100 px-5">
                            <div class="py-3"><dt class="text-xs text-slate-500">Assignee</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $task->assignee?->name ?? 'Unassigned' }}</dd></div>
                            <div class="py-3"><dt class="text-xs text-slate-500">Created by</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $task->creator?->name ?? '—' }}</dd></div>
                            <div class="py-3"><dt class="text-xs text-slate-500">Priority</dt><dd class="mt-1 text-sm text-slate-800">{{ ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'][$task->priority] ?? $task->priority }}</dd></div>
                            <div class="py-3"><dt class="text-xs text-slate-500">Start date</dt><dd class="mt-1 text-sm text-slate-800">{{ $task->start_date?->format('M j, Y') ?? '—' }}</dd></div>
                            <div class="py-3"><dt class="text-xs text-slate-500">Due date</dt><dd class="mt-1 text-sm text-slate-800">{{ $task->due_date?->format('M j, Y') ?? '—' }}</dd></div>
                        </dl>
                    </section>

                    @can('update', $task)
                        <section class="app-surface p-5">
                            <h2 class="app-section-title">Update status</h2>
                            <form action="{{ route('tasks.updateStatus', $task) }}" method="POST" class="mt-4 space-y-3">
                                @csrf
                                <label>
                                    <span class="app-label mb-1">Issue status</span>
                                    <select name="status" class="app-field">
                                        @foreach (['not_started' => 'Todo', 'in_progress' => 'In Progress', 'waiting_review' => 'In Review', 'needs_revision' => 'Needs Revision', 'approved' => 'Done'] as $value => $label)
                                            <option value="{{ $value }}" {{ $task->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                @if ($task->status === 'approved')
                                    <label>
                                        <span class="app-label mb-1">Reopen reason</span>
                                        <textarea name="reopen_reason" rows="3" class="app-field" placeholder="Required when changing the status."></textarea>
                                    </label>
                                @endif
                                <button type="submit" class="app-button w-full">Save status</button>
                            </form>
                        </section>
                    @endcan
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
