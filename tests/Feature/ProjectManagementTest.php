<?php

namespace Tests\Feature;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pm_and_product_owner_see_all_projects_in_list(): void
    {
        $first = Project::factory()->create(['key' => 'AAA-01', 'name' => 'Alpha Project']);
        $second = Project::factory()->create(['key' => 'BBB-02', 'name' => 'Beta Project']);

        foreach ([
            User::factory()->admin()->create(),
            User::factory()->pm()->create(),
            User::factory()->productOwner()->create(),
        ] as $user) {
            $this->actingAs($user)
                ->get(route('projects.index'))
                ->assertOk()
                ->assertSee($first->name)
                ->assertSee($second->name);
        }
    }

    public function test_developer_and_qa_see_only_assigned_projects(): void
    {
        $assigned = Project::factory()->create(['key' => 'OWN-01', 'name' => 'Assigned Project']);
        $hidden = Project::factory()->create(['key' => 'HID-02', 'name' => 'Hidden Project']);

        $dev = User::factory()->developer()->create();
        $qa = User::factory()->qa()->create();

        ProjectMember::factory()->create(['project_id' => $assigned->id, 'user_id' => $dev->id]);
        ProjectMember::factory()->create(['project_id' => $assigned->id, 'user_id' => $qa->id]);

        foreach ([$dev, $qa] as $user) {
            $this->actingAs($user)
                ->get(route('projects.index'))
                ->assertOk()
                ->assertSee($assigned->name)
                ->assertDontSee($hidden->name);

            $this->actingAs($user)->get(route('projects.show', $assigned))->assertOk();
            $this->actingAs($user)->get(route('projects.show', $hidden))->assertForbidden();
        }
    }

    public function test_non_managers_cannot_create_activate_or_add_members(): void
    {
        $project = Project::factory()->draft()->create();
        $candidate = User::factory()->developer()->create();

        $po = User::factory()->productOwner()->create();
        $dev = User::factory()->developer()->create();
        $qa = User::factory()->qa()->create();

        foreach ([$po, $dev, $qa] as $user) {
            $this->actingAs($user)->get(route('projects.create'))->assertForbidden();
            $this->actingAs($user)->getJson(route('projects.suggest-profile'))->assertForbidden();
            $this->actingAs($user)->post(route('projects.store'), [
                'key' => 'NOPE-1',
                'name' => 'Unauthorized',
                'objective' => 'Should fail.',
                'team_size' => 2,
                'duration_weeks' => 4,
                'criticality' => ProjectCriticality::Low->value,
            ])->assertForbidden();
            $this->actingAs($user)->post(route('projects.activate', $project))->assertForbidden();
            $this->actingAs($user)->post(route('projects.members.store', $project), [
                'user_id' => $candidate->id,
            ])->assertForbidden();
        }
    }

    public function test_suggest_profile_endpoint_returns_resolved_profile(): void
    {
        $pm = User::factory()->pm()->create();

        $this->actingAs($pm)
            ->getJson(route('projects.suggest-profile', [
                'team_size' => 3,
                'duration_weeks' => 6,
                'has_external_customer' => 0,
                'has_contract' => 0,
                'criticality' => 'low',
            ]))
            ->assertOk()
            ->assertExactJson(['profile' => 'lite', 'label' => 'Lite']);

        $this->actingAs($pm)
            ->getJson(route('projects.suggest-profile', [
                'team_size' => 4,
                'duration_weeks' => 6,
                'has_external_customer' => 0,
                'has_contract' => 0,
                'criticality' => 'medium',
            ]))
            ->assertOk()
            ->assertExactJson(['profile' => 'standard', 'label' => 'Standard']);

        $this->actingAs($pm)
            ->getJson(route('projects.suggest-profile', [
                'team_size' => 2,
                'duration_weeks' => 3,
                'has_external_customer' => 1,
                'has_contract' => 0,
                'criticality' => 'low',
            ]))
            ->assertOk()
            ->assertExactJson(['profile' => 'formal', 'label' => 'Formal']);
    }

    public function test_pm_can_create_project_starting_as_draft_and_override_profile(): void
    {
        $pm = User::factory()->pm()->create();

        $this->actingAs($pm)
            ->get(route('projects.create'))
            ->assertOk()
            ->assertSee('Suggested Profile');

        $response = $this->actingAs($pm)->post(route('projects.store'), [
            'key' => 'crm-01',
            'name' => 'CRM Refresh',
            'objective' => 'Modernize internal CRM workflows.',
            'team_size' => 2,
            'duration_weeks' => 4,
            'has_external_customer' => '0',
            'has_contract' => '0',
            'criticality' => ProjectCriticality::Low->value,
            'profile' => ProjectProfile::Formal->value,
            'status' => ProjectStatus::Active->value,
        ]);

        $project = Project::where('key', 'CRM-01')->firstOrFail();

        $response->assertRedirect(route('projects.show', $project));
        $this->assertSame(ProjectStatus::Draft, $project->status);
        $this->assertSame(ProjectProfile::Formal, $project->profile);
        $this->assertSame('Modernize internal CRM workflows.', $project->objective);
    }

    public function test_creating_project_without_profile_uses_resolver(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('projects.store'), [
            'key' => 'AUTO-01',
            'name' => 'Auto Profile Project',
            'objective' => 'Verify resolver fallback.',
            'team_size' => 5,
            'duration_weeks' => 8,
            'criticality' => ProjectCriticality::Medium->value,
        ])->assertRedirect();

        $project = Project::where('key', 'AUTO-01')->firstOrFail();

        $this->assertSame(ProjectProfile::Standard, $project->profile);
        $this->assertSame(ProjectStatus::Draft, $project->status);
    }

    public function test_project_creation_validates_required_objective_and_unique_key(): void
    {
        $pm = User::factory()->pm()->create();
        Project::factory()->create(['key' => 'DUP-01']);

        $this->actingAs($pm)
            ->post(route('projects.store'), [
                'key' => 'dup-01',
                'name' => 'Duplicate Project',
                'objective' => '',
                'team_size' => 2,
                'duration_weeks' => 4,
                'criticality' => ProjectCriticality::Low->value,
            ])
            ->assertSessionHasErrors(['key', 'objective']);
    }

    public function test_admin_and_pm_can_activate_draft_project(): void
    {
        $draft = Project::factory()->draft()->create();
        $pm = User::factory()->pm()->create();

        $this->actingAs($pm)
            ->get(route('projects.show', $draft))
            ->assertOk()
            ->assertSee('Activate Project');

        $this->actingAs($pm)
            ->post(route('projects.activate', $draft))
            ->assertRedirect(route('projects.show', $draft));

        $this->assertSame(ProjectStatus::Active, $draft->fresh()->status);

        $this->actingAs($pm)
            ->get(route('projects.show', $draft))
            ->assertOk()
            ->assertDontSee('Activate Project');
    }

    public function test_admin_and_pm_can_add_member_and_duplicates_are_rejected(): void
    {
        $project = Project::factory()->create();
        $pm = User::factory()->pm()->create();
        $dev = User::factory()->developer()->create();

        $this->actingAs($pm)
            ->post(route('projects.members.store', $project), ['user_id' => $dev->id])
            ->assertRedirect(route('projects.show', $project));

        $this->assertDatabaseHas('project_members', [
            'project_id' => $project->id,
            'user_id' => $dev->id,
        ]);

        $this->actingAs($pm)
            ->post(route('projects.members.store', $project), ['user_id' => $dev->id])
            ->assertSessionHasErrors('user_id');
    }
}
