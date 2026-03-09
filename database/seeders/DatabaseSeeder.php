<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Character;
use App\Models\Item;
use App\Models\InventoryMovement;
use App\Models\ActionLog;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $players = User::factory(3)->create([
            'role' => User::ROLE_PLAYER,
        ]);

        $weapons = Item::factory(6)->weapon()->create();
        $armors = Item::factory(6)->armor()->create();
        $consumables = Item::factory(6)->consumable()->create();
        $allItems = $weapons->concat($armors)->concat($consumables);

        $characters = collect();
        foreach ($players as $player) {
            $characters = $characters->concat(Character::factory(2)->create(['user_id' => $player->id]));
        }

        $lootCount = 0;
        $equipCount = 0;
        $unequipCount = 0;
        $dropCount = 0;

        $logs = [];

        $createMovement = function ($character, $item, $type) use (&$lootCount, &$equipCount, &$unequipCount, &$dropCount, &$logs, $admin) {
            $movement = InventoryMovement::create([
                'character_id' => $character->id,
                'item_id' => $item->id,
                'type' => $type,
            ]);

            if ($type === InventoryMovement::TYPE_LOOT) $lootCount++;
            if ($type === InventoryMovement::TYPE_EQUIP) $equipCount++;
            if ($type === InventoryMovement::TYPE_UNEQUIP) $unequipCount++;
            if ($type === InventoryMovement::TYPE_DROP) $dropCount++;

            $logs[] = [
                'action' => 'inventory_movement_created',
                'user_id' => $character->user_id,
                'character_id' => $character->id,
                'item_id' => $item->id,
                'metadata' => ['type' => $type, 'seeded' => true],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        };

        $charFullEquip = $characters[0];
        $weaponToEquip = $weapons->first();
        $headArmor = $armors->where('slot', 'head')->first() ?? $armors[0];
        $chestArmor = $armors->where('slot', 'chest')->first() ?? $armors[1];
        
        $createMovement($charFullEquip, $weaponToEquip, InventoryMovement::TYPE_LOOT);
        $createMovement($charFullEquip, $weaponToEquip, InventoryMovement::TYPE_EQUIP);
        
        $createMovement($charFullEquip, $headArmor, InventoryMovement::TYPE_LOOT);
        $createMovement($charFullEquip, $headArmor, InventoryMovement::TYPE_EQUIP);
        
        $createMovement($charFullEquip, $chestArmor, InventoryMovement::TYPE_LOOT);
        $createMovement($charFullEquip, $chestArmor, InventoryMovement::TYPE_EQUIP);

        $charUnequipped = $characters[1];
        $createMovement($charUnequipped, $weapons[1], InventoryMovement::TYPE_LOOT);
        $createMovement($charUnequipped, $armors[2], InventoryMovement::TYPE_LOOT);
        $createMovement($charUnequipped, $consumables[0], InventoryMovement::TYPE_LOOT);
        $createMovement($charUnequipped, $consumables[1], InventoryMovement::TYPE_LOOT);

        $charEmpty = $characters[2];
        $createMovement($charEmpty, $weapons[2], InventoryMovement::TYPE_LOOT);
        $createMovement($charEmpty, $weapons[2], InventoryMovement::TYPE_DROP);
        $createMovement($charEmpty, $armors[3], InventoryMovement::TYPE_LOOT);
        $createMovement($charEmpty, $armors[3], InventoryMovement::TYPE_DROP);

        $remainingChars = [$characters[3], $characters[4], $characters[5]];
        $currentCharIdx = 0;

        while($lootCount < 30 || $equipCount < 10 || $unequipCount < 10 || $dropCount < 10) {
            $char = $remainingChars[$currentCharIdx % 3];
            $item = $allItems->random();
            $currentCharIdx++;

            if ($lootCount < 30) {
                $createMovement($char, $item, InventoryMovement::TYPE_LOOT);
            } elseif ($equipCount < 10) {
                $createMovement($char, $item, InventoryMovement::TYPE_EQUIP);
            } elseif ($unequipCount < 10) {
                $createMovement($char, $item, InventoryMovement::TYPE_UNEQUIP);
            } elseif ($dropCount < 10) {
                $createMovement($char, $item, InventoryMovement::TYPE_DROP);
            }
        }

        foreach ($characters as $char) {
            $logs[] = [
                'action' => 'character_created',
                'user_id' => $char->user_id,
                'character_id' => $char->id,
                'metadata' => ['seeded' => true],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($allItems as $item) {
            $logs[] = [
                'action' => 'item_created',
                'user_id' => $admin->id,
                'item_id' => $item->id,
                'metadata' => ['seeded' => true, 'type' => $item->type],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        ActionLog::insert($logs);
    }
}
