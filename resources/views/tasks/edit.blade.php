<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('tasks.show', $task) }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to issue</a>
            <h1 class="app-page-title mt-2">Edit issue</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $task->title }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('tasks.update', $task) }}" method="POST" class="app-surface space-y-6 p-5 sm:p-7">
                @csrf
                @method('PUT')
                <section>
                    <h2 class="app-section-title">Issue details</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Project</span>
                            <select name="project_id" required class="app-field">
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                            @error('project_id') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Issue title</span>
                            <input name="title" value="{{ old('title', $task->title) }}" required class="app-field">
                            @error('title') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Label</span>
                            <input name="label" value="{{ old('label', $task->label) }}" maxlength="40" class="app-field" placeholder="Feature, Bug, Documentation">
                            @error('label') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Assignee</span>
                            <select name="assignee_id" class="app-field">
                                <option value="">Unassigned</option>
                                @foreach ($assignees as $assignee)
                                    <option value="{{ $assignee->id }}" {{ old('assignee_id', $task->assignee_id) == $assignee->id ? 'selected' : '' }}>{{ $assignee->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="app-label mb-1">Priority</span>
                            <select name="priority" class="app-field">
                                @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('priority', $task->priority) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="app-label mb-1">Start date</span>
                            <input type="date" name="start_date" value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}" class="app-field">
                            @error('start_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Due date</span>
                            <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="app-field">
                            @error('due_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Status</span>
                            <select name="status" class="app-field">
                                @foreach (['not_started' => 'Todo', 'in_progress' => 'In Progress', 'waiting_review' => 'In Review', 'needs_revision' => 'Needs Revision', 'approved' => 'Done'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $task->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        @if ($task->status === 'approved')
                            <label>
                                <span class="app-label mb-1">Reopen reason</span>
                                <input name="reopen_reason" value="{{ old('reopen_reason') }}" class="app-field">
                                <span class="app-help">Required when changing the completed status.</span>
                                @error('reopen_reason') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                            </label>
                        @endif
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Description</span>
                            <textarea name="description" rows="3" class="app-field">{{ old('description', $task->description) }}</textarea>
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Completion criteria</span>
                            <textarea name="completion_criteria" rows="2" class="app-field">{{ old('completion_criteria', $task->completion_criteria) }}</textarea>
                        </label>
                    </div>
                </section>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('tasks.show', $task) }}" class="app-button-secondary">Cancel</a>
                    <button type="submit" class="app-button">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
