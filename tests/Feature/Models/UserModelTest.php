<?php

namespace Tests\Feature\Models;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_defaults_to_developer_at_database_level(): void
    {
        $id = DB::table('users')->insertGetId([
            'name' => 'Default Role User',
            'email' => 'default@example.com',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = User::findOrFail($id);

        $this->assertSame(UserRole::Developer, $user->role);
    }

    public function test_user_factory_role_states_cast_correctly(): void
    {
        $this->assertSame(UserRole::Admin, User::factory()->admin()->create()->fresh()->role);
        $this->assertSame(UserRole::PM, User::factory()->pm()->create()->fresh()->role);
        $this->assertSame(UserRole::ProductOwner, User::factory()->productOwner()->create()->fresh()->role);
        $this->assertSame(UserRole::Developer, User::factory()->developer()->create()->fresh()->role);
        $this->assertSame(UserRole::QA, User::factory()->qa()->create()->fresh()->role);
    }

    public function test_has_role_checks_against_one_or_more_roles(): void
    {
        $pm = User::factory()->pm()->create();

        $this->assertTrue($pm->hasRole(UserRole::PM));
        $this->assertTrue($pm->hasRole(UserRole::Admin, UserRole::PM));
        $this->assertFalse($pm->hasRole(UserRole::Developer, UserRole::QA));
    }

    public function test_user_relationships_with_projects_and_memberships(): void
    {
        $user = User::factory()->developer()->create();
        $project = Project::factory()->create();

        $membership = ProjectMember::factory()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);

        $this->assertCount(1, $user->projects);
        $this->assertTrue($user->projects->first()->is($project));
        $this->assertInstanceOf(ProjectMember::class, $user->projects->first()->pivot);
        $this->assertNotNull($user->projects->first()->pivot->joined_at);

        $this->assertCount(1, $user->projectMemberships);
        $this->assertTrue($user->projectMemberships->first()->is($membership));
    }
}
