<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'type' => fake()->randomElement([\App\Models\Item::TYPE_WEAPON, \App\Models\Item::TYPE_ARMOR, \App\Models\Item::TYPE_CONSUMABLE]),
            'slot' => fake()->randomElement(['head', 'chest', 'legs', 'hands', 'feet', 'main_hand', 'off_hand']),
            'power' => fake()->numberBetween(1, 100),
        ];
    }

    public function weapon(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => \App\Models\Item::TYPE_WEAPON,
            'slot' => fake()->randomElement(['main_hand', 'off_hand', 'two_handed']),
        ]);
    }

    public function armor(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => \App\Models\Item::TYPE_ARMOR,
            'slot' => fake()->randomElement(['head', 'chest', 'legs', 'hands', 'feet']),
        ]);
    }

    public function consumable(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => \App\Models\Item::TYPE_CONSUMABLE,
            'slot' => null,
        ]);
    }
}
