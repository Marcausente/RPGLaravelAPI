<?php

namespace Database\Factories;

use App\Models\Character;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryMovementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'character_id' => Character::factory(),
            'item_id'      => Item::factory(),
            'type'         => $this->faker->randomElement(['LOOT', 'EQUIP', 'UNEQUIP', 'DROP']),
            'executed_at'  => now(),
        ];
    }

    public function loot(): static
    {
        return $this->state(['type' => 'LOOT']);
    }

    public function equip(): static
    {
        return $this->state(['type' => 'EQUIP']);
    }

    public function unequip(): static
    {
        return $this->state(['type' => 'UNEQUIP']);
    }

    public function drop(): static
    {
        return $this->state(['type' => 'DROP']);
    }
}