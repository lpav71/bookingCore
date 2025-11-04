<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuideFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'experience_years' => $this->faker->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}