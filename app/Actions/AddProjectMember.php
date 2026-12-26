<?php

namespace App\Actions;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;

class AddProjectMember
{
    public function execute(Project $project, User $user): ProjectMember
    {
        return ProjectMember::firstOrCreate(
            [
                'project_id' => $project->id,
                'user_id' => $user->id,
            ],
            [
                'joined_at' => now(),
            ],
        );
    }
}
