<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        if ($user->isAdministrator()) {
            return true;
        }

        return $project->members()->where('users.id', $user->id)->exists() || $project->leader_id === $user->id;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->isAdministrator() || $project->leader_id === $user->id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->isAdministrator() || $project->leader_id === $user->id;
    }
}
