<?php

namespace App\Http\Controllers;

use App\Actions\ActivateProject;
use App\Actions\AddProjectMember;
use App\Actions\CreateProject;
use App\Actions\ResolveProjectProfile;
use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Http\Requests\AddProjectMemberRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\SuggestProjectProfileRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Project::class);

        $projects = Project::query()
            ->visibleTo($request->user())
            ->withCount('members')
            ->latest()
            ->get();

        return view('projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(ResolveProjectProfile $resolver): View
    {
        Gate::authorize('create', Project::class);

        $suggestedProfile = $resolver->resolve(
            hasExternalCustomer: (bool) old('has_external_customer', false),
            hasContract: (bool) old('has_contract', false),
            criticality: ProjectCriticality::tryFrom((string) old('criticality', ProjectCriticality::Low->value))
                ?? ProjectCriticality::Low,
            teamSize: max(1, (int) old('team_size', 1)),
            durationWeeks: max(1, (int) old('duration_weeks', 1)),
        );

        return view('projects.create', [
            'criticalities' => ProjectCriticality::cases(),
            'profiles' => ProjectProfile::cases(),
            'suggestedProfile' => $suggestedProfile,
        ]);
    }

    public function suggestProfile(
        SuggestProjectProfileRequest $request,
        ResolveProjectProfile $resolver,
    ): JsonResponse {
        $profile = $resolver->resolve(
            hasExternalCustomer: $request->boolean('has_external_customer'),
            hasContract: $request->boolean('has_contract'),
            criticality: ProjectCriticality::from((string) $request->validated('criticality')),
            teamSize: (int) $request->validated('team_size'),
            durationWeeks: (int) $request->validated('duration_weeks'),
        );

        return response()->json([
            'profile' => $profile->value,
            'label' => $profile->label(),
        ]);
    }

    public function store(StoreProjectRequest $request, CreateProject $createProject): RedirectResponse
    {
        $project = $createProject->execute($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('status', "Project {$project->key} created as Draft.");
    }

    public function show(Request $request, Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load(['members' => fn ($query) => $query->orderBy('name')]);

        $availableUsers = $request->user()->can('addMember', $project)
            ? User::query()
                ->whereNotIn('id', $project->members->pluck('id'))
                ->orderBy('name')
                ->get()
            : collect();

        return view('projects.show', [
            'project' => $project,
            'availableUsers' => $availableUsers,
        ]);
    }

    public function activate(Project $project, ActivateProject $activateProject): RedirectResponse
    {
        Gate::authorize('activate', $project);

        $activateProject->execute($project);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', "Project {$project->key} is now Active.");
    }

    public function addMember(
        AddProjectMemberRequest $request,
        Project $project,
        AddProjectMember $addProjectMember,
    ): RedirectResponse {
        $member = User::findOrFail((int) $request->validated('user_id'));

        $addProjectMember->execute($project, $member);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', "{$member->name} added to {$project->key}.");
    }
}
