<?php

namespace Tests\Unit;

use App\Actions\ResolveProjectProfile;
use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ResolveProjectProfileTest extends TestCase
{
    #[DataProvider('profileCasesProvider')]
    public function test_it_resolves_project_profile_according_to_business_rules(
        bool $hasExternalCustomer,
        bool $hasContract,
        ProjectCriticality $criticality,
        int $teamSize,
        int $durationWeeks,
        ProjectProfile $expectedProfile,
    ): void {
        $resolver = new ResolveProjectProfile;

        $profile = $resolver->resolve(
            hasExternalCustomer: $hasExternalCustomer,
            hasContract: $hasContract,
            criticality: $criticality,
            teamSize: $teamSize,
            durationWeeks: $durationWeeks,
        );

        $this->assertSame($expectedProfile, $profile);
    }

    /**
     * @return array<string, array{bool, bool, ProjectCriticality, int, int, ProjectProfile}>
     */
    public static function profileCasesProvider(): array
    {
        return [
            'formal when external customer even if small and short' => [
                true, false, ProjectCriticality::Low, 2, 3, ProjectProfile::Formal,
            ],
            'formal when contract even if small and short' => [
                false, true, ProjectCriticality::Low, 2, 3, ProjectProfile::Formal,
            ],
            'formal when high criticality even if small and short' => [
                false, false, ProjectCriticality::High, 2, 3, ProjectProfile::Formal,
            ],
            'formal takes precedence over standard thresholds' => [
                true, true, ProjectCriticality::High, 10, 20, ProjectProfile::Formal,
            ],
            'lite at minimum values' => [
                false, false, ProjectCriticality::Low, 1, 1, ProjectProfile::Lite,
            ],
            'lite at exact upper boundary with low criticality' => [
                false, false, ProjectCriticality::Low, 3, 6, ProjectProfile::Lite,
            ],
            'lite at exact upper boundary with medium criticality' => [
                false, false, ProjectCriticality::Medium, 3, 6, ProjectProfile::Lite,
            ],
            'standard when team size exceeds three' => [
                false, false, ProjectCriticality::Low, 4, 6, ProjectProfile::Standard,
            ],
            'standard when duration exceeds six weeks' => [
                false, false, ProjectCriticality::Low, 3, 7, ProjectProfile::Standard,
            ],
            'standard when both exceed lite thresholds' => [
                false, false, ProjectCriticality::Medium, 8, 12, ProjectProfile::Standard,
            ],
        ];
    }
}
