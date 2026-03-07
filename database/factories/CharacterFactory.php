<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CharacterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'    => $this->faker->unique()->firstName() . ' ' . $this->faker->lastName(),
            'level'   => $this->faker->numberBetween(1, 50),
            'user_id' => User::factory(),
        ];
    }
}