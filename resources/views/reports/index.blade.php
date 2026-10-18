<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="app-page-title">Contribution report</h1>
                <p class="mt-1 text-sm text-slate-500">A summary of issues and evidence recorded across projects.</p>
            </div>
            <a href="{{ route('reports.export', request()->query()) }}" class="app-button-secondary self-start sm:self-auto">Download CSV</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="app-surface mb-4 p-4">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <label>
                        <span class="app-label mb-1">Project</span>
                        <select name="project_id" class="app-field">
                            <option value="">All projects</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="app-label mb-1">Member</span>
                        <select name="member_id" class="app-field">
                            <option value="">All members</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ request('member_id') == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="app-label mb-1">Issue status</span>
                        <select name="status" class="app-field">
                            <option value="">All statuses</option>
                            @foreach (['not_started' => 'Todo', 'in_progress' => 'In Progress', 'waiting_review' => 'In Review', 'needs_revision' => 'Needs Revision', 'approved' => 'Done'] as $value => $label)
                                <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="app-button">Apply filters</button>
                        @if (request()->hasAny(['project_id', 'member_id', 'status']))
                            <a href="{{ route('reports.index') }}" class="pb-2 text-sm font-medium text-slate-600 hover:text-slate-900">Clear filters</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="mb-3 text-sm text-slate-500">{{ $report->count() }} {{ \Illuminate\Support\Str::plural('member', $report->count()) }} shown</div>
            <div class="app-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Member</th>
                                <th scope="col" class="px-5 py-3">Matching issues</th>
                                <th scope="col" class="px-5 py-3">Todo</th>
                                <th scope="col" class="px-5 py-3">In progress</th>
                                <th scope="col" class="px-5 py-3">In review</th>
                                <th scope="col" class="px-5 py-3">Needs revision</th>
                                <th scope="col" class="px-5 py-3">Approved evidence</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($report as $userItem)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <p class="font-medium text-slate-900">{{ $userItem->name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $userItem->email }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-sm tabular-nums text-slate-800">{{ $userItem->assignedTasks->count() }}</td>
                                    <td class="px-5 py-3.5 text-sm tabular-nums text-slate-700">{{ $userItem->assignedTasks->where('status', 'not_started')->count() }}</td>
                                    <td class="px-5 py-3.5 text-sm tabular-nums text-slate-700">{{ $userItem->assignedTasks->where('status', 'in_progress')->count() }}</td>
                                    <td class="px-5 py-3.5 text-sm tabular-nums text-slate-700">{{ $userItem->assignedTasks->where('status', 'waiting_review')->count() }}</td>
                                    <td class="px-5 py-3.5 text-sm tabular-nums text-slate-700">{{ $userItem->assignedTasks->where('status', 'needs_revision')->count() }}</td>
                                    <td class="px-5 py-3.5 text-sm tabular-nums text-slate-700">{{ $userItem->assignedTasks->sum('approved_evidences_count') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-10 text-center">
                                        <p class="font-medium text-slate-800">No data matches these filters.</p>
                                        <p class="mt-1 text-sm text-slate-500">Try another project, member, or status.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">This report is based on saved issues and evidence. Results respect your project access.</p>
        </div>
    </div>
</x-app-layout>
