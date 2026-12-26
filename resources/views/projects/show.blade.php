@extends('layouts.app')

@section('title', $project->key . ' — ' . $project->name)

@section('content')
    <div class="page-header">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span class="mono" style="font-size: 14px;">{{ $project->key }}</span>
                <span class="badge badge-{{ $project->status->value }}">{{ $project->status->label() }}</span>
            </div>
            <h1 class="page-title" style="margin-top: 4px;">{{ $project->name }}</h1>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            @if ($project->status === \App\Enums\ProjectStatus::Draft)
                @can('activate', $project)
                    <form method="POST" action="{{ route('projects.activate', $project) }}">
                        @csrf
                        <button type="submit" class="btn btn-success">Activate Project</button>
                    </form>
                @endcan
            @endif
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to Projects</a>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Objective</h2>
        <p style="margin: 0; font-size: 15px; color: #334155;">{{ $project->objective }}</p>
    </div>

    <div class="card">
        <h2 class="card-title">Project Details</h2>
        <dl class="meta-grid">
            <div class="meta-item">
                <dt>Profile</dt>
                <dd>
                    <span class="badge badge-{{ $project->profile->value }}">
                        {{ $project->profile->label() }}
                    </span>
                </dd>
            </div>
            <div class="meta-item">
                <dt>Criticality</dt>
                <dd>
                    <span class="badge badge-{{ $project->criticality->value }}">
                        {{ $project->criticality->label() }}
                    </span>
                </dd>
            </div>
            <div class="meta-item">
                <dt>Status</dt>
                <dd>
                    <span class="badge badge-{{ $project->status->value }}">
                        {{ $project->status->label() }}
                    </span>
                </dd>
            </div>
            <div class="meta-item">
                <dt>Team Size</dt>
                <dd>{{ $project->team_size }} {{ \Illuminate\Support\Str::plural('person', $project->team_size) }}</dd>
            </div>
            <div class="meta-item">
                <dt>Duration</dt>
                <dd>{{ $project->duration_weeks }} {{ \Illuminate\Support\Str::plural('week', $project->duration_weeks) }}</dd>
            </div>
            <div class="meta-item">
                <dt>External Customer</dt>
                <dd>{{ $project->has_external_customer ? 'Yes' : 'No' }}</dd>
            </div>
            <div class="meta-item">
                <dt>Contract</dt>
                <dd>{{ $project->has_contract ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>
    </div>

    <div class="card card-flush">
        <div style="padding: 20px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-bottom: 1px solid #e2e8f0;">
            <h2 class="card-title" style="margin: 0;">Members ({{ $project->members->count() }})</h2>

            @can('addMember', $project)
                @if ($availableUsers->isNotEmpty())
                    <form method="POST" action="{{ route('projects.members.store', $project) }}" class="inline-form">
                        @csrf
                        <select name="user_id" aria-label="Select user to add" required>
                            <option value="">Select user...</option>
                            @foreach ($availableUsers as $candidate)
                                <option value="{{ $candidate->id }}">
                                    {{ $candidate->name }} ({{ $candidate->role->label() }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Add Member</button>
                    </form>
                @else
                    <span class="field-hint" style="margin: 0;">All users are already assigned to this project.</span>
                @endif
            @endcan
        </div>

        @error('user_id')
            <div style="padding: 12px 24px 0;">
                <div class="alert alert-error" style="margin-bottom: 0;">{{ $message }}</div>
            </div>
        @enderror

        @if ($project->members->isEmpty())
            <div class="empty-state">No members have been assigned to this project yet.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project->members as $member)
                            <tr>
                                <td style="font-weight: 600;">{{ $member->name }}</td>
                                <td style="color: #64748b;">{{ $member->email }}</td>
                                <td>
                                    <span class="badge badge-lite">{{ $member->role->label() }}</span>
                                </td>
                                <td style="color: #64748b;">
                                    {{ $member->pivot->joined_at?->format('Y-m-d') ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
