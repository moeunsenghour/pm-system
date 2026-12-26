<?php

namespace App\Http\Requests;

use App\Enums\ProjectCriticality;
use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuggestProjectProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Project::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'has_external_customer' => $this->boolean('has_external_customer'),
            'has_contract' => $this->boolean('has_contract'),
            'team_size' => $this->input('team_size', 1),
            'duration_weeks' => $this->input('duration_weeks', 1),
            'criticality' => $this->input('criticality', ProjectCriticality::Low->value),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'team_size' => ['required', 'integer', 'min:1', 'max:1000'],
            'duration_weeks' => ['required', 'integer', 'min:1', 'max:520'],
            'has_external_customer' => ['required', 'boolean'],
            'has_contract' => ['required', 'boolean'],
            'criticality' => ['required', Rule::enum(ProjectCriticality::class)],
        ];
    }
}
