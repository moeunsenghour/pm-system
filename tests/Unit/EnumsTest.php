<?php

namespace Tests\Unit;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EnumsTest extends TestCase
{
    public function test_user_role_cases_values_and_labels(): void
    {
        $this->assertSame([
            'admin' => 'Admin',
            'pm' => 'PM',
            'product_owner' => 'Product Owner',
            'developer' => 'Developer',
            'qa' => 'QA',
        ], $this->enumMap(UserRole::cases()));
    }

    #[DataProvider('projectCreationPermissionsProvider')]
    public function test_user_role_can_create_projects(UserRole $role, bool $expected): void
    {
        $this->assertSame($expected, $role->canCreateProjects());
    }

    /**
     * @return array<string, array{UserRole, bool}>
     */
    public static function projectCreationPermissionsProvider(): array
    {
        return [
            'admin' => [UserRole::Admin, true],
            'pm' => [UserRole::PM, true],
            'product owner' => [UserRole::ProductOwner, false],
            'developer' => [UserRole::Developer, false],
            'qa' => [UserRole::QA, false],
        ];
    }

    #[DataProvider('viewAllProjectsPermissionsProvider')]
    public function test_user_role_can_view_all_projects(UserRole $role, bool $expected): void
    {
        $this->assertSame($expected, $role->canViewAllProjects());
    }

    /**
     * @return array<string, array{UserRole, bool}>
     */
    public static function viewAllProjectsPermissionsProvider(): array
    {
        return [
            'admin' => [UserRole::Admin, true],
            'pm' => [UserRole::PM, true],
            'product owner' => [UserRole::ProductOwner, true],
            'developer' => [UserRole::Developer, false],
            'qa' => [UserRole::QA, false],
        ];
    }

    public function test_project_criticality_cases_values_and_labels(): void
    {
        $this->assertSame([
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
        ], $this->enumMap(ProjectCriticality::cases()));
    }

    public function test_project_profile_cases_values_and_labels(): void
    {
        $this->assertSame([
            'formal' => 'Formal',
            'lite' => 'Lite',
            'standard' => 'Standard',
        ], $this->enumMap(ProjectProfile::cases()));
    }

    public function test_project_status_cases_values_and_labels(): void
    {
        $this->assertSame([
            'draft' => 'Draft',
            'active' => 'Active',
        ], $this->enumMap(ProjectStatus::cases()));
    }

    /**
     * @param  list<UserRole|ProjectCriticality|ProjectProfile|ProjectStatus>  $cases
     * @return array<string, string>
     */
    private function enumMap(array $cases): array
    {
        $map = [];

        foreach ($cases as $case) {
            $map[$case->value] = $case->label();
        }

        return $map;
    }
}
