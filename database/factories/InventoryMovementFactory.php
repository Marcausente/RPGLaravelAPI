<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InventoryMovement>
 */
class InventoryMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'character_id' => \App\Models\Character::factory(),
            'item_id' => \App\Models\Item::factory(),
            'type' => fake()->randomElement([
                \App\Models\InventoryMovement::TYPE_LOOT,
                \App\Models\InventoryMovement::TYPE_EQUIP,
                \App\Models\InventoryMovement::TYPE_UNEQUIP,
                \App\Models\InventoryMovement::TYPE_DROP,
            ]),
        ];
    }
}
