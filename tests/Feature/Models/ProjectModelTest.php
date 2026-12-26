<?php

namespace Tests\Feature\Models;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProjectModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_table_does_not_have_created_by_column(): void
    {
        $this->assertFalse(Schema::hasColumn('projects', 'created_by'));
    }

    public function test_objective_is_required(): void
    {
        $this->expectException(QueryException::class);

        Project::factory()->create(['objective' => null]);
    }

    public function test_project_key_must_be_unique(): void
    {
        Project::factory()->create(['key' => 'PMS-01']);

        $this->expectException(QueryException::class);

        Project::factory()->create(['key' => 'PMS-01']);
    }

    public function test_database_defaults_and_model_casts(): void
    {
        $id = DB::table('projects')->insertGetId([
            'key' => 'DEF-01',
            'name' => 'Default Project',
            'objective' => 'Verify database defaults.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $project = Project::findOrFail($id);

        $this->assertSame(1, $project->team_size);
        $this->assertSame(1, $project->duration_weeks);
        $this->assertFalse($project->has_external_customer);
        $this->assertFalse($project->has_contract);
        $this->assertSame(ProjectCriticality::Low, $project->criticality);
        $this->assertSame(ProjectProfile::Lite, $project->profile);
        $this->assertSame(ProjectStatus::Draft, $project->status);
    }

    public function test_project_factory_states_resolve_consistent_profiles_and_statuses(): void
    {
        $lite = Project::factory()->lite()->create();
        $standard = Project::factory()->standard()->create();
        $formal = Project::factory()->formal()->create();
        $external = Project::factory()->lite()->withExternalCustomer()->create();
        $contract = Project::factory()->lite()->withContract()->create();
        $high = Project::factory()->lite()->highCriticality()->create();
        $active = Project::factory()->active()->create();

        $this->assertSame(ProjectProfile::Lite, $lite->profile);
        $this->assertSame(ProjectStatus::Draft, $lite->status);
        $this->assertSame(ProjectProfile::Standard, $standard->profile);
        $this->assertSame(ProjectProfile::Formal, $formal->profile);
        $this->assertSame(ProjectProfile::Formal, $external->profile);
        $this->assertSame(ProjectProfile::Formal, $contract->profile);
        $this->assertSame(ProjectProfile::Formal, $high->profile);
        $this->assertSame(ProjectStatus::Active, $active->status);
    }

    public function test_project_members_relationship_and_cascade_delete(): void
    {
        $project = Project::factory()->create();
        $user = User::factory()->qa()->create();

        ProjectMember::factory()->create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);

        $this->assertCount(1, $project->members);
        $this->assertTrue($project->members->first()->is($user));
        $this->assertCount(1, $project->projectMemberships);

        $project->delete();

        $this->assertDatabaseCount('project_members', 0);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_visible_to_scope_grants_full_visibility_to_admin_pm_and_product_owner(): void
    {
        $projectA = Project::factory()->create();
        $projectB = Project::factory()->create();

        $admin = User::factory()->admin()->create();
        $pm = User::factory()->pm()->create();
        $po = User::factory()->productOwner()->create();

        $expectedIds = [$projectA->id, $projectB->id];
        sort($expectedIds);

        foreach ([$admin, $pm, $po] as $user) {
            $visibleIds = Project::visibleTo($user)->pluck('id')->sort()->values()->all();
            $this->assertSame($expectedIds, $visibleIds);
        }
    }

    public function test_visible_to_scope_limits_developer_and_qa_to_their_own_projects(): void
    {
        $assignedProject = Project::factory()->create();
        Project::factory()->create();

        $developer = User::factory()->developer()->create();
        $qa = User::factory()->qa()->create();
        $unassignedDeveloper = User::factory()->developer()->create();

        ProjectMember::factory()->create([
            'project_id' => $assignedProject->id,
            'user_id' => $developer->id,
        ]);

        ProjectMember::factory()->create([
            'project_id' => $assignedProject->id,
            'user_id' => $qa->id,
        ]);

        $this->assertSame([$assignedProject->id], Project::visibleTo($developer)->pluck('id')->all());
        $this->assertSame([$assignedProject->id], Project::visibleTo($qa)->pluck('id')->all());
        $this->assertSame([], Project::visibleTo($unassignedDeveloper)->pluck('id')->all());
    }
}
