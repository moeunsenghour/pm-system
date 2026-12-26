<?php

namespace Database\Factories;

use App\Actions\ResolveProjectProfile;
use App\Enums\ProjectCriticality;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => sprintf('PRJ-%03d', fake()->unique()->numberBetween(1, 999)),
            'name' => fake()->words(3, true),
            'objective' => fake()->sentence(),
            'team_size' => fake()->numberBetween(1, 3),
            'duration_weeks' => fake()->numberBetween(1, 6),
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Low,
            'profile' => function (array $attributes) {
                $criticality = $attributes['criticality'] instanceof ProjectCriticality
                    ? $attributes['criticality']
                    : ProjectCriticality::from($attributes['criticality']);

                return (new ResolveProjectProfile)->resolve(
                    hasExternalCustomer: (bool) $attributes['has_external_customer'],
                    hasContract: (bool) $attributes['has_contract'],
                    criticality: $criticality,
                    teamSize: (int) $attributes['team_size'],
                    durationWeeks: (int) $attributes['duration_weeks'],
                );
            },
            'status' => ProjectStatus::Draft,
        ];
    }

    public function lite(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_size' => fake()->numberBetween(1, 3),
            'duration_weeks' => fake()->numberBetween(1, 6),
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Low,
        ]);
    }

    public function standard(): static
    {
        return $this->state(fn (array $attributes) => [
            'team_size' => fake()->numberBetween(4, 10),
            'duration_weeks' => fake()->numberBetween(7, 24),
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Medium,
        ]);
    }

    public function formal(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_external_customer' => true,
            'has_contract' => true,
            'criticality' => ProjectCriticality::High,
        ]);
    }

    public function withExternalCustomer(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_external_customer' => true,
        ]);
    }

    public function withContract(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_contract' => true,
        ]);
    }

    public function highCriticality(): static
    {
        return $this->state(fn (array $attributes) => [
            'criticality' => ProjectCriticality::High,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::Draft,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::Active,
        ]);
    }
}
