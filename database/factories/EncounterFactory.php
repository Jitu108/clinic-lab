<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\EncounterStatus;
use App\Models\Member;
use App\Models\Provider;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class EncounterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'member_id' => Member::factory(),
            'provider_id' => Provider::factory(),
            'service_date' => fake()->dateTimeBetween('-2 years', '0 years')->format('Y-m-d'),
            'status' => EncounterStatus::Scheduled,
            'type' => fake()->randomElement([
                'Televisit',
                'In Home',
                'In Clinic',
            ]),
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => EncounterStatus::Cancelled,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => EncounterStatus::Completed,
        ]);
    }
}
