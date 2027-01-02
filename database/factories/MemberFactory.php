<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'tenant_id' => Tenant::factory(),
            'mrn' => 'MRN-'.fake()->unique()->numerify('######'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'dob' => fake()->dateTimeBetween('-95 years', '-18 years')->format('Y-m-d'),
            'status' => MemberStatus::Active,
            'meta' => ['language' => fake()->randomElement(['en', 'es', 'vi'])],

        ];
    }

    public function deceased(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => MemberStatus::Deceased,
        ]);
    }

    public function spanishSpeaking(): static
    {
        return $this->state(fn (array $attributes): array => [
            'meta' => ['language' => 'es', 'interpreter' => true],
        ]);
    }
}
