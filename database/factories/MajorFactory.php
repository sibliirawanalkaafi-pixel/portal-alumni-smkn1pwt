<?php

namespace Database\Factories;

use App\Models\Major;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Major>
 */
class MajorFactory extends Factory
{
    public function definition(): array
    {
        $code = strtoupper(fake()->unique()->lexify('???'));
        $name = "Kompetensi {$code}";

        return [
            'code' => $code,
            'name' => $name,
            'slug' => Str::slug($code),
            'description' => fake()->paragraph(),
            'competency_summary' => fake()->sentence(12),
        ];
    }
}
