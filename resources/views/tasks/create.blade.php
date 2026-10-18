<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('tasks.index') }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to issues</a>
            <h1 class="app-page-title mt-2">New issue</h1>
            <p class="mt-1 text-sm text-slate-500">Define the expected outcome, assignee, and due date.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @if ($projects->isEmpty())
                <div class="app-surface p-6">
                    <p class="font-semibold text-slate-900">You do not lead any projects yet.</p>
                    <p class="mt-1 text-sm text-slate-600">Create a project before adding an issue.</p>
                    <a href="{{ route('projects.create') }}" class="mt-4 inline-flex text-sm font-medium text-blue-700 hover:text-blue-900">Create a project</a>
                </div>
            @else
            <form action="{{ route('tasks.store') }}" method="POST" class="app-surface space-y-6 p-5 sm:p-7">
                @csrf
                <section>
                    <h2 class="app-section-title">Issue details</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Project</span>
                            <select name="project_id" required class="app-field">
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" {{ old('project_id', request('project_id')) == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                            @error('project_id') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Issue title</span>
                            <input name="title" value="{{ old('title') }}" required class="app-field">
                            @error('title') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Label</span>
                            <input name="label" value="{{ old('label') }}" maxlength="40" class="app-field" placeholder="Feature, Bug, Documentation">
                            @error('label') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Assignee</span>
                            <select name="assignee_id" class="app-field">
                                <option value="">Unassigned</option>
                                @foreach ($assignees as $assignee)
                                    <option value="{{ $assignee->id }}" {{ old('assignee_id') == $assignee->id ? 'selected' : '' }}>{{ $assignee->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="app-label mb-1">Priority</span>
                            <select name="priority" class="app-field">
                                @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('priority', 'medium') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="app-label mb-1">Start date</span>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" class="app-field">
                            @error('start_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Due date</span>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" class="app-field">
                            @error('due_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Description</span>
                            <textarea name="description" rows="3" class="app-field">{{ old('description') }}</textarea>
                            @error('description') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Completion criteria</span>
                            <textarea name="completion_criteria" rows="2" class="app-field">{{ old('completion_criteria') }}</textarea>
                            <span class="app-help">Describe the work or evidence required to complete this issue.</span>
                        </label>
                    </div>
                </section>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('tasks.index') }}" class="app-button-secondary">Cancel</a>
                    <button type="submit" class="app-button">Create issue</button>
                </div>
            </form>
            @endif
        </div>
    </div>
</x-app-layout>
