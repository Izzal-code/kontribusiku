<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('projects.index') }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to projects</a>
            <h1 class="app-page-title mt-2">Create project</h1>
            <p class="mt-1 text-sm text-slate-500">Add the basic details. You can add issues and members later.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('projects.store') }}" method="POST" class="app-surface space-y-6 p-5 sm:p-7">
                @csrf
                <section>
                    <h2 class="app-section-title">Project details</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label>
                            <span class="app-label mb-1">Project name</span>
                            <input name="name" value="{{ old('name') }}" required class="app-field">
                            @error('name') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Project code</span>
                            <input name="code" value="{{ old('code') }}" required class="app-field">
                            <span class="app-help">Use a short, recognizable code.</span>
                            @error('code') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Start date</span>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" class="app-field">
                            @error('start_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Project due date</span>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" class="app-field">
                            @error('end_date') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Description</span>
                            <textarea name="description" rows="3" class="app-field">{{ old('description') }}</textarea>
                            @error('description') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Objective</span>
                            <textarea name="objective" rows="2" class="app-field">{{ old('objective') }}</textarea>
                            @error('objective') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Status</span>
                            <select name="status" class="app-field">
                                @foreach (['draft' => 'Draft', 'active' => 'Active', 'completed' => 'Completed', 'archived' => 'Archived'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', 'active') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </section>

                <section class="border-t border-slate-200 pt-5">
                    <h2 class="app-section-title">Initial members <span class="font-normal text-slate-500">(optional)</span></h2>
                    <p class="app-help">You can add or manage members from the project page later.</p>
                    <div class="mt-3 max-h-56 space-y-1 overflow-y-auto rounded-lg border border-slate-200 p-2">
                        @forelse ($members as $member)
                            <label class="flex cursor-pointer items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-slate-50">
                                <input type="checkbox" name="members[]" value="{{ $member->id }}" {{ in_array($member->id, old('members', [])) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                                <span class="min-w-0"><span class="block font-medium text-slate-800">{{ $member->name }}</span><span class="block truncate text-xs text-slate-500">{{ $member->email }}</span></span>
                            </label>
                        @empty
                            <p class="px-3 py-2 text-sm text-slate-500">There are no other accounts to add yet.</p>
                        @endforelse
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('projects.index') }}" class="app-button-secondary">Cancel</a>
                    <button type="submit" class="app-button">Save project</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
