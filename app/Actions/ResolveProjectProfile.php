<?php

namespace App\Actions;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;

class ResolveProjectProfile
{
    public function resolve(
        bool $hasExternalCustomer,
        bool $hasContract,
        ProjectCriticality $criticality,
        int $teamSize,
        int $durationWeeks,
    ): ProjectProfile {
        if ($hasExternalCustomer || $hasContract || $criticality === ProjectCriticality::High) {
            return ProjectProfile::Formal;
        }

        if ($teamSize <= 3 && $durationWeeks <= 6) {
            return ProjectProfile::Lite;
        }

        return ProjectProfile::Standard;
    }
}
