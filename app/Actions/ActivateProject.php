<?php

namespace App\Actions;

use App\Enums\ProjectStatus;
use App\Models\Project;

class ActivateProject
{
    public function execute(Project $project): Project
    {
        if ($project->status !== ProjectStatus::Active) {
            $project->update([
                'status' => ProjectStatus::Active,
            ]);
        }

        return $project->refresh();
    }
}
