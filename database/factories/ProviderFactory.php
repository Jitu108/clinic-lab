<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProviderFactory extends Factory
{
    public function definition(): array
    {

        return [
            'tenant_id' => Tenant::factory(),
            'npi' => 'NPI-'.fake()->unique()->numerify('######'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            // With the help of Claude
            'speciality' => fake()->optional(0.8)->randomElement([
                'Cardiology',
                'Dermatology',
                'Family Medicine',
                'Neurology',
                'Oncology',
                'Orthopedics',
                'Pediatrics',
                'Psychiatry',
            ]),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
