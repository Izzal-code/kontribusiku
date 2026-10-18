<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkEvidence;

class WorkEvidencePolicy
{
    public function view(User $user, WorkEvidence $evidence): bool
    {
        if ($user->isAdministrator()) {
            return true;
        }

        return $evidence->task->project->leader_id === $user->id || $evidence->user_id === $user->id || $evidence->task->project->members()->where('users.id', $user->id)->exists();
    }

    public function review(User $user, WorkEvidence $evidence): bool
    {
        return $user->isAdministrator() || $evidence->task->project->leader_id === $user->id;
    }
}
