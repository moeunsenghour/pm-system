<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_and_pm_can_create_activate_and_add_members(): void
    {
        $project = Project::factory()->draft()->create();

        $admin = User::factory()->admin()->create();
        $pm = User::factory()->pm()->create();
        $po = User::factory()->productOwner()->create();
        $dev = User::factory()->developer()->create();
        $qa = User::factory()->qa()->create();

        foreach ([$admin, $pm] as $user) {
            $this->assertTrue($user->can('create', Project::class));
            $this->assertTrue($user->can('activate', $project));
            $this->assertTrue($user->can('addMember', $project));
        }

        foreach ([$po, $dev, $qa] as $user) {
            $this->assertFalse($user->can('create', Project::class));
            $this->assertFalse($user->can('activate', $project));
            $this->assertFalse($user->can('addMember', $project));
        }
    }

    public function test_visibility_policy_for_all_roles(): void
    {
        $project = Project::factory()->create();

        $admin = User::factory()->admin()->create();
        $pm = User::factory()->pm()->create();
        $po = User::factory()->productOwner()->create();
        $assignedDev = User::factory()->developer()->create();
        $unassignedDev = User::factory()->developer()->create();
        $assignedQa = User::factory()->qa()->create();
        $unassignedQa = User::factory()->qa()->create();

        ProjectMember::factory()->create(['project_id' => $project->id, 'user_id' => $assignedDev->id]);
        ProjectMember::factory()->create(['project_id' => $project->id, 'user_id' => $assignedQa->id]);

        foreach ([$admin, $pm, $po, $assignedDev, $assignedQa] as $user) {
            $this->assertTrue($user->can('view', $project));
        }

        foreach ([$unassignedDev, $unassignedQa] as $user) {
            $this->assertFalse($user->can('view', $project));
        }
    }
}
