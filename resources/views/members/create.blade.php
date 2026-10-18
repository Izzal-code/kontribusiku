<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('members.index') }}" class="text-xs font-medium text-blue-700 hover:text-blue-900">← Back to members</a>
            <h1 class="app-page-title mt-2">Add member</h1>
            <p class="mt-1 text-sm text-slate-500">Create an account and choose the project the member will join.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if ($projects->isEmpty() && Auth::user()->isProjectLeader())
                <div class="app-surface p-6">
                    <p class="font-semibold text-slate-900">You do not lead any projects yet.</p>
                    <p class="mt-1 text-sm text-slate-600">Create a project before adding a member.</p>
                    <a href="{{ route('projects.create') }}" class="mt-4 inline-flex text-sm font-medium text-blue-700 hover:text-blue-900">Create project</a>
                </div>
            @else
                <form action="{{ route('members.store') }}" method="POST" class="app-surface space-y-6 p-5 sm:p-7">
                    @csrf

                    <section>
                        <h2 class="app-section-title">Account details</h2>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="sm:col-span-2">
                                <span class="app-label mb-1">Full name</span>
                                <input name="name" value="{{ old('name') }}" required autocomplete="name" class="app-field">
                                @error('name') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                            </label>
                            <label class="sm:col-span-2">
                                <span class="app-label mb-1">Email address</span>
                                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="app-field">
                                @error('email') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                            </label>
                            <label>
                                <span class="app-label mb-1">Temporary password</span>
                                <input type="password" name="password" required autocomplete="new-password" class="app-field">
                                @error('password') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                            </label>
                            <label>
                                <span class="app-label mb-1">Confirm password</span>
                                <input type="password" name="password_confirmation" required autocomplete="new-password" class="app-field">
                            </label>
                        </div>
                    </section>

                    @if (Auth::user()->isAdministrator())
                        <section class="border-t border-slate-200 pt-5">
                            <h2 class="app-section-title">Access</h2>
                            <label class="mt-4 block">
                                <span class="app-label mb-1">Account role</span>
                                <select name="role" required class="app-field">
                                    <option value="member" {{ old('role', 'member') === 'member' ? 'selected' : '' }}>Member</option>
                                    <option value="project_leader" {{ old('role') === 'project_leader' ? 'selected' : '' }}>Project lead</option>
                                    <option value="administrator" {{ old('role') === 'administrator' ? 'selected' : '' }}>Administrator</option>
                                </select>
                                @error('role') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                            </label>
                        </section>
                    @else
                        <input type="hidden" name="role" value="member">
                    @endif

                    <section class="border-t border-slate-200 pt-5">
                        <h2 class="app-section-title">Project membership</h2>
                        <label class="mt-4 block">
                            <span class="app-label mb-1">Project</span>
                            <select name="project_id" class="app-field" {{ Auth::user()->isProjectLeader() ? 'required' : '' }}>
                                @if (Auth::user()->isAdministrator())
                                    <option value="">Do not assign to a project</option>
                                @endif
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                            <span class="app-help">Project leads can only add members to projects they lead.</span>
                            @error('project_id') <span class="mt-1 block text-sm text-red-700">{{ $message }}</span> @enderror
                        </label>
                    </section>

                    <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('members.index') }}" class="app-button-secondary">Cancel</a>
                        <button type="submit" class="app-button">Create account</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
