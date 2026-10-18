<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity_type',
        'subject_type',
        'subject_id',
        'summary',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    public function scopeVisibleTo(Builder $query, User $user, array $projectIds): Builder
    {
        if ($user->isAdministrator()) {
            return $query;
        }

        $taskIds = Task::query()->whereIn('project_id', $projectIds)->select('id');

        return $query->where(function ($visibleQuery) use ($user, $projectIds, $taskIds) {
            $visibleQuery->where('user_id', $user->id)
                ->orWhere(function ($subjectQuery) use ($projectIds) {
                    $subjectQuery->where('subject_type', Project::class)
                        ->whereIn('subject_id', $projectIds);
                })->orWhere(function ($subjectQuery) use ($taskIds) {
                    $subjectQuery->where('subject_type', Task::class)
                        ->whereIn('subject_id', $taskIds);
                })->orWhere(function ($subjectQuery) use ($taskIds) {
                    $subjectQuery->where('subject_type', WorkEvidence::class)
                        ->whereIn('subject_id', function ($evidenceQuery) use ($taskIds) {
                            $evidenceQuery->select('id')
                                ->from('work_evidence')
                                ->whereIn('task_id', $taskIds);
                        });
                });
        });
    }

    public static function record(string $activityType, ?User $user, string $summary, $subject = null, array $metadata = []): self
    {
        $subjectType = $subject ? $subject::class : null;
        $subjectId = $subject ? $subject->getKey() : null;

        return self::create([
            'user_id' => $user?->id,
            'activity_type' => $activityType,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'summary' => $summary,
            'metadata' => $metadata,
        ]);
    }
}
