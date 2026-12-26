<?php

namespace App\Actions;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Support\Str;

class CreateProject
{
    public function __construct(
        private readonly ResolveProjectProfile $resolveProjectProfile,
    ) {}

    /**
     * @param  array{
     *     key: string,
     *     name: string,
     *     objective: string,
     *     team_size: int|string,
     *     duration_weeks: int|string,
     *     has_external_customer?: bool,
     *     has_contract?: bool,
     *     criticality: ProjectCriticality|string,
     *     profile?: ProjectProfile|string|null,
     * }  $data
     */
    public function execute(array $data): Project
    {
        $hasExternalCustomer = (bool) ($data['has_external_customer'] ?? false);
        $hasContract = (bool) ($data['has_contract'] ?? false);
        $teamSize = (int) $data['team_size'];
        $durationWeeks = (int) $data['duration_weeks'];
        $criticality = $data['criticality'] instanceof ProjectCriticality
            ? $data['criticality']
            : ProjectCriticality::from($data['criticality']);

        $profile = match (true) {
            ($data['profile'] ?? null) instanceof ProjectProfile => $data['profile'],
            is_string($data['profile'] ?? null) && $data['profile'] !== '' => ProjectProfile::from($data['profile']),
            default => $this->resolveProjectProfile->resolve(
                hasExternalCustomer: $hasExternalCustomer,
                hasContract: $hasContract,
                criticality: $criticality,
                teamSize: $teamSize,
                durationWeeks: $durationWeeks,
            ),
        };

        return Project::create([
            'key' => Str::upper(trim($data['key'])),
            'name' => trim($data['name']),
            'objective' => trim($data['objective']),
            'team_size' => $teamSize,
            'duration_weeks' => $durationWeeks,
            'has_external_customer' => $hasExternalCustomer,
            'has_contract' => $hasContract,
            'criticality' => $criticality,
            'profile' => $profile,
            'status' => ProjectStatus::Draft,
        ]);
    }
}
