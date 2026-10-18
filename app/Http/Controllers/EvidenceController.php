<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Task;
use App\Models\WorkEvidence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EvidenceController extends Controller
{
    public function create(Task $task): View
    {
        $this->authorize('view', $task);

        return view('evidences.create', compact('task'));
    }

    public function store(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('view', $task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'evidence_type' => ['required', 'in:document,image,code,repository,link,note'],
            'external_url' => ['nullable', 'url'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx,txt,zip,csv,xlsx,xml,md', 'max:5120'],
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->storeAs(
                'private/evidence/'.$task->id,
                uniqid().'-'.$request->file('file')->getClientOriginalName(),
                'local'
            );
        }

        $version = $task->evidences()->max('version') ?? 0;
        $evidence = WorkEvidence::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'evidence_type' => $validated['evidence_type'],
            'external_url' => $validated['external_url'] ?? null,
            'file_path' => $filePath,
            'version' => (int) $version + 1,
            'status' => 'submitted',
        ]);

        $task->update(['status' => 'waiting_review']);

        ActivityLog::record('evidence_submitted', auth()->user(), 'Evidence submitted for issue: '.$task->title, $evidence, [
            'task_id' => $task->id,
            'version' => $evidence->version,
        ]);

        return redirect()->route('tasks.show', $task)->with('success', 'Work evidence submitted for review.');
    }

    public function review(Request $request, WorkEvidence $evidence): RedirectResponse
    {
        $this->authorize('review', $evidence);

        $validated = $request->validate([
            'decision' => ['required', 'in:approved,needs_revision'],
            'comment' => ['required', 'string'],
        ]);

        $evidence->reviews()->create([
            'reviewer_id' => auth()->id(),
            'decision' => $validated['decision'],
            'comment' => $validated['comment'],
            'reviewed_at' => now(),
        ]);

        $evidence->status = $validated['decision'] === 'approved' ? 'approved' : 'rejected';
        $evidence->save();

        $task = $evidence->task;
        $task->status = $validated['decision'] === 'approved' ? 'approved' : 'needs_revision';
        $task->save();

        $decisionLabel = $validated['decision'] === 'approved' ? 'approved' : 'changes requested';
        ActivityLog::record('evidence_reviewed', auth()->user(), 'Evidence '.$decisionLabel.' for issue: '.$task->title, $evidence, [
            'decision' => $validated['decision'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('tasks.show', $task)->with('success', 'Review saved.');
    }

    public function download(WorkEvidence $evidence)
    {
        $this->authorize('view', $evidence);

        if (! $evidence->file_path || ! Storage::disk('local')->exists($evidence->file_path)) {
            abort(404, 'Evidence file not available.');
        }

        $extension = pathinfo($evidence->file_path, PATHINFO_EXTENSION);
        $filename = $evidence->title.($extension ? '.'.$extension : '');

        return Storage::disk('local')->download($evidence->file_path, $filename);
    }
}
