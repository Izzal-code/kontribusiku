<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $projects = Project::query()
            ->when(! $user->isAdministrator(), function ($query) use ($user) {
                $query->where(function ($projectQuery) use ($user) {
                    $projectQuery->where('leader_id', $user->id)
                        ->orWhereHas('members', fn ($memberQuery) => $memberQuery->where('users.id', $user->id));
                });
            })
            ->orderBy('name')
            ->get();

        $visibleProjectIds = $projects->modelKeys();
        $members = User::query()
            ->when(! $user->isAdministrator(), function ($query) use ($user, $visibleProjectIds) {
                $query->where(function ($memberQuery) use ($user, $visibleProjectIds) {
                    $memberQuery->whereKey($user->id)
                        ->orWhereHas('assignedTasks', fn ($taskQuery) => $taskQuery->whereIn('project_id', $visibleProjectIds));
                });
            })
            ->orderBy('name')
            ->get();
        $selectedProjectId = $request->query('project_id');
        $selectedMemberId = $request->query('member_id');
        $selectedStatus = $request->query('status');

        $report = User::query()
            ->when($selectedMemberId, fn ($query) => $query->where('id', $selectedMemberId))
            ->with(['assignedTasks' => function ($query) use ($selectedProjectId, $selectedStatus) {
                $query->when($selectedProjectId, fn ($taskQuery) => $taskQuery->where('project_id', $selectedProjectId))
                    ->when($selectedStatus, fn ($taskQuery) => $taskQuery->where('status', $selectedStatus))
                    ->withCount(['evidences as approved_evidences_count' => fn ($evidenceQuery) => $evidenceQuery->where('status', 'approved')]);
            }])
            ->when(! $user->isAdministrator(), function ($query) use ($user, $visibleProjectIds) {
                $query->where(function ($memberQuery) use ($user, $visibleProjectIds) {
                    $memberQuery->whereKey($user->id)
                        ->orWhereHas('assignedTasks', fn ($taskQuery) => $taskQuery->whereIn('project_id', $visibleProjectIds));
                });
            })
            ->orderBy('name')
            ->get();

        return view('reports.index', compact('report', 'projects', 'members', 'selectedProjectId', 'selectedMemberId', 'selectedStatus'));
    }

    public function export(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $projectId = $request->query('project_id');
        $memberId = $request->query('member_id');
        $status = $request->query('status');

        $rows = Task::query()
            ->with(['project', 'assignee'])
            ->when($projectId, fn ($query) => $query->where('project_id', $projectId))
            ->when($memberId, fn ($query) => $query->where('assignee_id', $memberId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when(! $user->isAdministrator(), function ($query) use ($user) {
                $query->where(function ($taskQuery) use ($user) {
                    $taskQuery->where('assignee_id', $user->id)
                        ->orWhere('created_by', $user->id)
                        ->orWhereHas('project', fn ($projectQuery) => $projectQuery->where('leader_id', $user->id));
                });
            })
            ->get();

        $filename = 'kontribusiku-report.csv';

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Project', 'Issue', 'Assignee', 'Priority', 'Status', 'Evidence count', 'Approved evidence']);

            foreach ($rows as $task) {
                $approvedCount = $task->evidences()->where('status', 'approved')->count();
                fputcsv($handle, [
                    $task->project->name ?? '-',
                    $task->title,
                    $task->assignee?->name ?? 'Unassigned',
                    $task->priority,
                    $task->status,
                    $task->evidences()->count(),
                    $approvedCount,
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
