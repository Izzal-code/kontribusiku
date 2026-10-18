<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('projects.show', $project) }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to project</a>
            <h1 class="app-page-title mt-2">Edit project</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $project->name }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('projects.update', $project) }}" method="POST" class="app-surface space-y-6 p-5 sm:p-7">
                @csrf
                @method('PUT')
                <section>
                    <h2 class="app-section-title">Project details</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label>
                            <span class="app-label mb-1">Project name</span>
                            <input name="name" value="{{ old('name', $project->name) }}" required class="app-field">
                            @error('name') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Project code</span>
                            <input name="code" value="{{ old('code', $project->code) }}" required class="app-field">
                            @error('code') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Start date</span>
                            <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" class="app-field">
                            @error('start_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Project due date</span>
                            <input type="date" name="end_date" value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}" class="app-field">
                            @error('end_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Description</span>
                            <textarea name="description" rows="3" class="app-field">{{ old('description', $project->description) }}</textarea>
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Objective</span>
                            <textarea name="objective" rows="2" class="app-field">{{ old('objective', $project->objective) }}</textarea>
                        </label>
                        <label>
                            <span class="app-label mb-1">Status</span>
                            <select name="status" class="app-field">
                                @foreach (['draft' => 'Draft', 'active' => 'Active', 'completed' => 'Completed', 'archived' => 'Archived'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $project->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </section>

                <section class="border-t border-slate-200 pt-5">
                    <h2 class="app-section-title">Project members</h2>
                    <p class="app-help">Select the users who are part of this project.</p>
                    <div class="mt-3 max-h-56 space-y-1 overflow-y-auto rounded-lg border border-slate-200 p-2">
                        @foreach ($members as $member)
                            <label class="flex cursor-pointer items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-slate-50">
                                <input type="checkbox" name="members[]" value="{{ $member->id }}" {{ in_array($member->id, old('members', $project->members->pluck('id')->all())) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                                <span class="min-w-0"><span class="block font-medium text-slate-800">{{ $member->name }}</span><span class="block truncate text-xs text-slate-500">{{ $member->email }}</span></span>
                            </label>
                        @endforeach
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('projects.show', $project) }}" class="app-button-secondary">Cancel</a>
                    <button type="submit" class="app-button">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
