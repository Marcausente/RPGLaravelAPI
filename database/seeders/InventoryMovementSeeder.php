<?php

namespace Database\Seeders;

use App\Models\Character;
use App\Models\InventoryMovement;
use App\Models\Item;
use Illuminate\Database\Seeder;

class InventoryMovementSeeder extends Seeder
{
    public function run(): void
    {
        $characters = Character::all();
        $items      = Item::all();

        $weapons     = Item::where('type', 'weapon')->get();
        $bodyArmors  = Item::where('slot', 'body')->get();
        $headArmors  = Item::where('slot', 'head')->get();
        $consumables = Item::where('type', 'consumable')->get();

        // --- CASO 1: character con equipamiento completo (weapon + body + head) ---
        $fullyEquipped = $characters->first();

        InventoryMovement::create([
            'character_id' => $fullyEquipped->id,
            'item_id'      => $weapons->first()->id,
            'type'         => 'LOOT',
            'executed_at'  => now(),
        ]);
        InventoryMovement::create([
            'character_id' => $fullyEquipped->id,
            'item_id'      => $bodyArmors->first()->id,
            'type'         => 'LOOT',
            'executed_at'  => now(),
        ]);
        InventoryMovement::create([
            'character_id' => $fullyEquipped->id,
            'item_id'      => $headArmors->first()->id,
            'type'         => 'LOOT',
            'executed_at'  => now(),
        ]);
        InventoryMovement::create([
            'character_id' => $fullyEquipped->id,
            'item_id'      => $weapons->first()->id,
            'type'         => 'EQUIP',
            'executed_at'  => now(),
        ]);
        InventoryMovement::create([
            'character_id' => $fullyEquipped->id,
            'item_id'      => $bodyArmors->first()->id,
            'type'         => 'EQUIP',
            'executed_at'  => now(),
        ]);
        InventoryMovement::create([
            'character_id' => $fullyEquipped->id,
            'item_id'      => $headArmors->first()->id,
            'type'         => 'EQUIP',
            'executed_at'  => now(),
        ]);

        // --- CASO 2: character con inventario no vacío pero sin equipar ---
        $unequippedChar = $characters->get(1);

        foreach ($consumables->take(3) as $item) {
            InventoryMovement::create([
                'character_id' => $unequippedChar->id,
                'item_id'      => $item->id,
                'type'         => 'LOOT',
                'executed_at'  => now(),
            ]);
        }

        // --- CASO 3: character con inventario vacío ---
        // El tercer personaje no recibe ningún movimiento (queda vacío)

        // --- Resto de movimientos distribuidos entre los demás personajes ---
        $remainingChars = $characters->slice(3); // personajes 4, 5 y 6

        // Acumulamos contadores para cumplir la distribución mínima
        $lootCount    = 9;  // ya tenemos 9 LOOTs arriba (6 + 3)
        $equipCount   = 3;  // ya tenemos 3 EQUIPs arriba
        $unequipCount = 0;
        $dropCount    = 0;

        foreach ($remainingChars as $char) {
            // Cada personaje restante hace loot de varios items
            foreach ($items->random(5) as $item) {
                InventoryMovement::create([
                    'character_id' => $char->id,
                    'item_id'      => $item->id,
                    'type'         => 'LOOT',
                    'executed_at'  => now(),
                ]);
                $lootCount++;
            }
        }

        // Completar hasta 30 LOOTs
        while ($lootCount < 30) {
            InventoryMovement::factory()->loot()->create([
                'character_id' => $characters->random()->id,
                'item_id'      => $items->random()->id,
            ]);
            $lootCount++;
        }

        // Completar hasta 10 EQUIPs
        while ($equipCount < 10) {
            $char = $remainingChars->random();
            $item = $items->whereIn('slot', ['weapon', 'body', 'head'])->random();
            InventoryMovement::factory()->equip()->create([
                'character_id' => $char->id,
                'item_id'      => $item->id,
            ]);
            $equipCount++;
        }

        // Completar hasta 10 UNEQUIPs
        while ($unequipCount < 10) {
            InventoryMovement::factory()->unequip()->create([
                'character_id' => $characters->random()->id,
                'item_id'      => $items->random()->id,
            ]);
            $unequipCount++;
        }

        // Completar hasta 10 DROPs
        while ($dropCount < 10) {
            InventoryMovement::factory()->drop()->create([
                'character_id' => $characters->random()->id,
                'item_id'      => $items->random()->id,
            ]);
            $dropCount++;
        }
    }
}