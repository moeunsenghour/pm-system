<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        if ($user->role->canViewAllProjects()) {
            return true;
        }

        return $project->projectMemberships()
            ->where('user_id', $user->id)
            ->exists();
    }

    public function create(User $user): bool
    {
        return $user->role->canCreateProjects();
    }

    public function activate(User $user, Project $project): bool
    {
        return $user->role->canCreateProjects();
    }

    public function addMember(User $user, Project $project): bool
    {
        return $user->role->canCreateProjects();
    }
}
