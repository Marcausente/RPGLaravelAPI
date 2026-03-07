<?php

namespace Database\Seeders;

use App\Models\Character;
use App\Models\InventoryMovement;
use App\Models\Item;
use App\Models\Log;
use App\Models\User;
use Illuminate\Database\Seeder;

class MongoLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin      = User::where('role', 'admin')->first();
        $characters = Character::all();
        $items      = Item::all();
        $movements  = InventoryMovement::all();

        // Logs de character_created
        foreach ($characters as $character) {
            Log::create([
                'action'       => 'character_created',
                'user_id'      => $character->user_id,
                'character_id' => $character->id,
                'item_id'      => null,
                'metadata'     => [
                    'character_name' => $character->name,
                    'level'          => $character->level,
                ],
                'created_at' => now(),
            ]);
        }

        // Logs de item_created
        foreach ($items as $item) {
            Log::create([
                'action'       => 'item_created',
                'user_id'      => $admin->id,
                'character_id' => null,
                'item_id'      => $item->id,
                'metadata'     => [
                    'item_name' => $item->name,
                    'type'      => $item->type,
                    'slot'      => $item->slot,
                    'power'     => $item->power,
                ],
                'created_at' => now(),
            ]);
        }

        // Logs de inventory_movement_created
        foreach ($movements as $movement) {
            $character = $characters->find($movement->character_id);
            Log::create([
                'action'       => 'inventory_movement_created',
                'user_id'      => $character->user_id,
                'character_id' => $movement->character_id,
                'item_id'      => $movement->item_id,
                'metadata'     => [
                    'movement_type' => $movement->type,
                    'character_id'  => $movement->character_id,
                    'item_id'       => $movement->item_id,
                    'executed_at'   => $movement->executed_at,
                ],
                'created_at' => now(),
            ]);
        }
    }
}