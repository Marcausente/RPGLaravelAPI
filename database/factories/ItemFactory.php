<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        $type = $this->faker->randomElement(['weapon', 'armor', 'consumable']);

        $slot = match ($type) {
            'weapon'     => 'weapon',
            'armor'      => $this->faker->randomElement(['body', 'head']),
            'consumable' => null,
        };

        return [
            'name'  => $this->faker->unique()->word() . ' ' . ucfirst($type),
            'type'  => $type,
            'slot'  => $slot,
            'power' => $this->faker->numberBetween(1, 100),
        ];
    }

    public function weapon(): static
    {
        return $this->state([
            'type' => 'weapon',
            'slot' => 'weapon',
        ]);
    }

    public function armor(string $slot = null): static
    {
        return $this->state([
            'type' => 'armor',
            'slot' => $slot ?? $this->faker->randomElement(['body', 'head']),
        ]);
    }

    public function consumable(): static
    {
        return $this->state([
            'type' => 'consumable',
            'slot' => null,
        ]);
    }
}