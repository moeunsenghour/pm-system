<?php

namespace Tests\Feature;

use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_users_and_two_projects_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $expectedUsers = [
            'admin@demo.test' => UserRole::Admin,
            'pm@demo.test' => UserRole::PM,
            'po@demo.test' => UserRole::ProductOwner,
            'dev@demo.test' => UserRole::Developer,
            'qa@demo.test' => UserRole::QA,
        ];

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseCount('projects', 2);

        foreach ($expectedUsers as $email => $role) {
            $user = User::where('email', $email)->firstOrFail();
            $this->assertSame($role, $user->role);
            $this->assertTrue(Hash::check('password', $user->password));
        }

        $portal = Project::where('key', 'PORTAL-01')->firstOrFail();
        $this->assertSame(ProjectProfile::Formal, $portal->profile);
        $this->assertSame(ProjectStatus::Active, $portal->status);

        $tooling = Project::where('key', 'INT-01')->firstOrFail();
        $this->assertSame(ProjectProfile::Lite, $tooling->profile);
        $this->assertSame(ProjectStatus::Draft, $tooling->status);

        $dev = User::where('email', 'dev@demo.test')->firstOrFail();
        $qa = User::where('email', 'qa@demo.test')->firstOrFail();
        $this->assertSame([$portal->id], Project::visibleTo($dev)->pluck('id')->all());
        $this->assertSame([$portal->id], Project::visibleTo($qa)->pluck('id')->all());
    }
}
