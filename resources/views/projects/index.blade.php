@extends('layouts.app')

@section('title', 'Projects — PM System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Projects</h1>
            <p class="page-subtitle">
                @if (auth()->user()->role->canViewAllProjects())
                    Showing all projects.
                @else
                    Showing projects assigned to you.
                @endif
            </p>
        </div>

        @can('create', \App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="btn btn-primary">New Project</a>
        @endcan
    </div>

    <div class="card card-flush">
        @if ($projects->isEmpty())
            <div class="empty-state">
                No projects are available to you yet.
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Key</th>
                            <th>Name</th>
                            <th>Profile</th>
                            <th>Criticality</th>
                            <th>Status</th>
                            <th>Team</th>
                            <th>Duration</th>
                            <th>Members</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td class="mono">{{ $project->key }}</td>
                                <td>
                                    <a href="{{ route('projects.show', $project) }}" class="table-link">
                                        {{ $project->name }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $project->profile->value }}">
                                        {{ $project->profile->label() }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $project->criticality->value }}">
                                        {{ $project->criticality->label() }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $project->status->value }}">
                                        {{ $project->status->label() }}
                                    </span>
                                </td>
                                <td>{{ $project->team_size }}</td>
                                <td>{{ $project->duration_weeks }} wks</td>
                                <td>{{ $project->members_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
