<?php

namespace App\Http\Requests;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Project::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'key' => is_string($this->input('key')) ? strtoupper(trim($this->input('key'))) : $this->input('key'),
            'has_external_customer' => $this->boolean('has_external_customer'),
            'has_contract' => $this->boolean('has_contract'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/', Rule::unique('projects', 'key')],
            'name' => ['required', 'string', 'max:255'],
            'objective' => ['required', 'string'],
            'team_size' => ['required', 'integer', 'min:1', 'max:1000'],
            'duration_weeks' => ['required', 'integer', 'min:1', 'max:520'],
            'has_external_customer' => ['required', 'boolean'],
            'has_contract' => ['required', 'boolean'],
            'criticality' => ['required', Rule::enum(ProjectCriticality::class)],
            'profile' => ['nullable', Rule::enum(ProjectProfile::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'key.regex' => 'The project key may only contain uppercase letters, numbers, and hyphens.',
        ];
    }
}
