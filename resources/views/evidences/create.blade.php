<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('tasks.show', $task) }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to issue</a>
            <h1 class="app-page-title mt-2">Submit work evidence</h1>
            <p class="mt-1 text-sm text-slate-500">Issue: <span class="font-medium text-slate-700">{{ $task->title }}</span></p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('evidence.store', $task) }}" method="POST" enctype="multipart/form-data" class="app-surface space-y-5 p-5 sm:p-7">
                @csrf
                <section>
                    <h2 class="app-section-title">Submission details</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Title</span>
                            <input name="title" value="{{ old('title') }}" required class="app-field">
                            @error('title') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">Evidence type</span>
                            <select name="evidence_type" required class="app-field">
                                @foreach (['document' => 'Document', 'image' => 'Image', 'code' => 'Code', 'repository' => 'Repository', 'link' => 'Link', 'note' => 'Note'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('evidence_type', 'document') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('evidence_type') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label class="sm:col-span-2">
                            <span class="app-label mb-1">Description</span>
                            <textarea name="description" rows="4" class="app-field">{{ old('description') }}</textarea>
                            <span class="app-help">Describe what you completed and what should be reviewed.</span>
                            @error('description') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                    </div>
                </section>

                <section class="border-t border-slate-200 pt-5">
                    <h2 class="app-section-title">Attachments <span class="font-normal text-slate-500">(file or link)</span></h2>
                    <div class="mt-4 grid grid-cols-1 gap-4">
                        <label>
                            <span class="app-label mb-1">Choose a file</span>
                            <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt,.zip,.csv,.xlsx,.xml,.md" class="app-field file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700">
                            <span class="app-help">Maximum 5 MB. Formats: JPG, PNG, PDF, DOC, DOCX, TXT, ZIP, CSV, XLSX, XML, MD.</span>
                            @error('file') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span class="app-label mb-1">External link</span>
                            <input type="url" name="external_url" value="{{ old('external_url') }}" class="app-field" placeholder="https://">
                            <span class="app-help">Optional. For example, a repository or shared document link.</span>
                            @error('external_url') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('tasks.show', $task) }}" class="app-button-secondary">Cancel</a>
                    <button type="submit" class="app-button">Submit for review</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
