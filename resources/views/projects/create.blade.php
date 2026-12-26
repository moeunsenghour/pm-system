@extends('layouts.app')

@section('title', 'New Project — PM System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">New Project</h1>
            <p class="page-subtitle">New projects always start in Draft status. The suggested profile updates live from the project attributes.</p>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to Projects</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">Please fix the validation errors below.</div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('projects.store') }}" id="project-form">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="key">Project Key</label>
                    <input id="key" type="text" name="key" value="{{ old('key') }}" placeholder="e.g. CRM-01" maxlength="20" required>
                    <div class="field-hint">Uppercase letters, numbers, and hyphens only.</div>
                    @error('key')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="name">Project Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Customer Portal" required>
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field form-full">
                    <label for="objective">Objective</label>
                    <textarea id="objective" name="objective" rows="3" placeholder="What outcome should this project deliver?" required>{{ old('objective') }}</textarea>
                    @error('objective')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="team_size">Team Size</label>
                    <input id="team_size" type="number" name="team_size" value="{{ old('team_size', 1) }}" min="1" max="1000" required>
                    @error('team_size')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="duration_weeks">Duration (Weeks)</label>
                    <input id="duration_weeks" type="number" name="duration_weeks" value="{{ old('duration_weeks', 1) }}" min="1" max="520" required>
                    @error('duration_weeks')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="criticality">Criticality</label>
                    <select id="criticality" name="criticality" required>
                        @foreach ($criticalities as $criticality)
                            <option value="{{ $criticality->value }}" @selected(old('criticality', 'low') === $criticality->value)>
                                {{ $criticality->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('criticality')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Project Factors</label>
                    <div class="checkbox-group">
                        <label class="checkbox-label">
                            <input id="has_external_customer" type="checkbox" name="has_external_customer" value="1" @checked(old('has_external_customer'))>
                            <span>External customer</span>
                        </label>
                        <label class="checkbox-label">
                            <input id="has_contract" type="checkbox" name="has_contract" value="1" @checked(old('has_contract'))>
                            <span>Contract</span>
                        </label>
                    </div>
                </div>

                <div class="field form-full">
                    <div class="profile-box">
                        <div>
                            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; margin-bottom: 4px;">
                                Suggested Profile
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <span id="suggested-profile-badge" class="badge badge-{{ $suggestedProfile->value }}">
                                    {{ $suggestedProfile->label() }}
                                </span>
                                <span id="profile-status-note" class="field-hint" style="margin: 0;">
                                    Based on current team size, duration, criticality, customer, and contract.
                                </span>
                                <button type="button" id="reset-profile-btn" class="btn btn-secondary btn-sm" style="display: none;">
                                    Use suggested
                                </button>
                            </div>
                        </div>

                        <div class="field" style="min-width: 200px;">
                            <label for="profile">Selected Profile</label>
                            <select id="profile" name="profile">
                                @foreach ($profiles as $profile)
                                    <option value="{{ $profile->value }}" @selected(old('profile', $suggestedProfile->value) === $profile->value)>
                                        {{ $profile->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('profile')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Create Draft Project</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const endpoint = @json(route('projects.suggest-profile'));
        const teamSizeInput = document.getElementById('team_size');
        const durationInput = document.getElementById('duration_weeks');
        const criticalityInput = document.getElementById('criticality');
        const externalInput = document.getElementById('has_external_customer');
        const contractInput = document.getElementById('has_contract');
        const profileSelect = document.getElementById('profile');
        const badge = document.getElementById('suggested-profile-badge');
        const statusNote = document.getElementById('profile-status-note');
        const resetBtn = document.getElementById('reset-profile-btn');

        let suggestedValue = @json($suggestedProfile->value);
        let manuallyOverridden = profileSelect.value !== suggestedValue;
        let timer = null;

        function updateOverrideUi() {
            const isOverridden = profileSelect.value !== suggestedValue;
            manuallyOverridden = isOverridden;
            resetBtn.style.display = isOverridden ? 'inline-flex' : 'none';
            statusNote.textContent = isOverridden
                ? 'Manually overridden. You can keep your selection or revert to the suggestion.'
                : 'Based on current team size, duration, criticality, customer, and contract.';
        }

        function fetchSuggestion() {
            const params = new URLSearchParams({
                team_size: Math.max(1, parseInt(teamSizeInput.value || '1', 10)),
                duration_weeks: Math.max(1, parseInt(durationInput.value || '1', 10)),
                criticality: criticalityInput.value,
                has_external_customer: externalInput.checked ? '1' : '0',
                has_contract: contractInput.checked ? '1' : '0',
            });

            fetch(`${endpoint}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
            })
                .then((res) => (res.ok ? res.json() : null))
                .then((data) => {
                    if (!data) return;

                    suggestedValue = data.profile;
                    badge.textContent = data.label;
                    badge.className = `badge badge-${data.profile}`;

                    if (!manuallyOverridden) {
                        profileSelect.value = data.profile;
                    }

                    updateOverrideUi();
                })
                .catch(() => {});
        }

        function scheduleFetch() {
            clearTimeout(timer);
            timer = setTimeout(fetchSuggestion, 150);
        }

        [teamSizeInput, durationInput].forEach((el) => el.addEventListener('input', scheduleFetch));
        [criticalityInput, externalInput, contractInput].forEach((el) => el.addEventListener('change', scheduleFetch));

        profileSelect.addEventListener('change', updateOverrideUi);
        resetBtn.addEventListener('click', function () {
            profileSelect.value = suggestedValue;
            updateOverrideUi();
        });

        updateOverrideUi();
    })();
</script>
@endpush
