<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        if ($user->isAdministrator()) {
            return true;
        }

        return $task->project->leader_id === $user->id || $task->assignee_id === $user->id || $task->project->members()->where('users.id', $user->id)->exists();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->isAdministrator() || $task->project->leader_id === $user->id || $task->assignee_id === $user->id;
    }
}
