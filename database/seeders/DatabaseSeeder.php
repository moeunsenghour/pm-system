<?php

namespace Database\Seeders;

use App\Actions\ResolveProjectProfile;
use App\Enums\ProjectCriticality;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demoUsers = [
            ['name' => 'Demo Admin', 'email' => 'admin@demo.test', 'role' => UserRole::Admin],
            ['name' => 'Demo PM', 'email' => 'pm@demo.test', 'role' => UserRole::PM],
            ['name' => 'Demo Product Owner', 'email' => 'po@demo.test', 'role' => UserRole::ProductOwner],
            ['name' => 'Demo Developer', 'email' => 'dev@demo.test', 'role' => UserRole::Developer],
            ['name' => 'Demo QA', 'email' => 'qa@demo.test', 'role' => UserRole::QA],
        ];

        $users = [];

        foreach ($demoUsers as $data) {
            $users[$data['role']->value] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ],
            );
        }

        $resolver = new ResolveProjectProfile;

        $portal = Project::updateOrCreate(
            ['key' => 'PORTAL-01'],
            [
                'name' => 'Customer Billing Portal',
                'objective' => 'Deliver a self-service billing and invoicing portal for enterprise customers.',
                'team_size' => 6,
                'duration_weeks' => 16,
                'has_external_customer' => true,
                'has_contract' => true,
                'criticality' => ProjectCriticality::High,
                'profile' => $resolver->resolve(
                    hasExternalCustomer: true,
                    hasContract: true,
                    criticality: ProjectCriticality::High,
                    teamSize: 6,
                    durationWeeks: 16,
                ),
                'status' => ProjectStatus::Active,
            ],
        );

        $tooling = Project::updateOrCreate(
            ['key' => 'INT-01'],
            [
                'name' => 'Internal CLI Tooling',
                'objective' => 'Streamline local developer setup and release verification scripts.',
                'team_size' => 2,
                'duration_weeks' => 4,
                'has_external_customer' => false,
                'has_contract' => false,
                'criticality' => ProjectCriticality::Low,
                'profile' => $resolver->resolve(
                    hasExternalCustomer: false,
                    hasContract: false,
                    criticality: ProjectCriticality::Low,
                    teamSize: 2,
                    durationWeeks: 4,
                ),
                'status' => ProjectStatus::Draft,
            ],
        );

        foreach (['pm', 'developer', 'qa'] as $roleKey) {
            ProjectMember::firstOrCreate(
                ['project_id' => $portal->id, 'user_id' => $users[$roleKey]->id],
                ['joined_at' => now()],
            );
        }

        ProjectMember::firstOrCreate(
            ['project_id' => $tooling->id, 'user_id' => $users['pm']->id],
            ['joined_at' => now()],
        );
    }
}
