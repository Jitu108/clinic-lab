<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    #[Override]
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'code' => fake()->unique()->bothify('ten-?????'), // With the help of Claude
            'settings' => [],
        ];
    }
}
