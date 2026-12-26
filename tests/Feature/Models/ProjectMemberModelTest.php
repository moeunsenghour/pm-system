<?php

namespace Tests\Feature\Models;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProjectMemberModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_members_table_does_not_have_role_column(): void
    {
        $this->assertFalse(Schema::hasColumn('project_members', 'role'));
    }

    public function test_project_member_uniqueness_constraint(): void
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        ProjectMember::factory()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);

        $this->expectException(QueryException::class);

        ProjectMember::factory()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_project_member_casts_and_relationships(): void
    {
        $project = Project::factory()->create();
        $user = User::factory()->developer()->create();

        $membership = ProjectMember::factory()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ])->fresh();

        $this->assertInstanceOf(CarbonInterface::class, $membership->joined_at);
        $this->assertTrue($membership->project->is($project));
        $this->assertTrue($membership->user->is($user));
    }

    public function test_deleting_user_cascades_to_project_members(): void
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        ProjectMember::factory()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);

        $user->delete();

        $this->assertDatabaseCount('project_members', 0);
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
    }
}
