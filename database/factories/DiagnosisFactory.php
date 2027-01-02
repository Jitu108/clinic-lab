<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Diagnosis;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

class DiagnosisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'icd10_code' => fake()->unique()->regexify('[A-Z][0-9]{2}\.[0-9]'), // With the help of Claude
            'description' => fake()->sentence(4)
        ];
    }
}
