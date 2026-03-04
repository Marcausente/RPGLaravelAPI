<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{

    public function index(Request $request)
    {
        return response()->json($request->user()->characters);
    }


    public function store(\App\Http\Requests\StoreCharacterRequest $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('create', Character::class);

        $character = $request->user()->characters()->create($request->validated());

        return response()->json($character, 201);
    }


    public function show(Character $character)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $character);

        return response()->json($character);
    }

 
    public function update(\App\Http\Requests\UpdateCharacterRequest $request, Character $character)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $character);

        $character->update($request->validated());

        return response()->json($character);
    }


    
    public function destroy(Character $character)
    {
        \Illuminate\Support\Facades\Gate::authorize('delete', $character);

        $character->delete();

        return response()->noContent();
    }

    public function inventory(Character $character)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $character);

        $inventory = [];

        $movements = $character->inventoryMovements()->with('item')->get();

        foreach ($movements as $movement) {
            $itemId = $movement->item_id;
            
            if (!isset($inventory[$itemId])) {
                $inventory[$itemId] = [
                    'item' => $movement->item,
                    'quantity' => 0,
                ];
            }

            if ($movement->type === \App\Models\InventoryMovement::TYPE_LOOT) {
                $inventory[$itemId]['quantity'] += 1;
            } elseif ($movement->type === \App\Models\InventoryMovement::TYPE_DROP) {
                $inventory[$itemId]['quantity'] -= 1;
            }
        }

        // Filter out items with 0 or less quantity and re-index array
        $finalInventory = array_values(array_filter($inventory, function ($entry) {
            return $entry['quantity'] > 0;
        }));

        return response()->json($finalInventory);
    }

    public function equipment(Character $character)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $character);

        $equipment = [];
        $movements = $character->inventoryMovements()->with('item')->orderBy('executed_at', 'asc')->get();

        foreach ($movements as $movement) {
            $slot = $movement->item->slot;
            
            // Only process items that have a slot (equipment)
            if ($slot) {
                if ($movement->type === \App\Models\InventoryMovement::TYPE_EQUIP) {
                    $equipment[$slot] = $movement->item;
                } elseif ($movement->type === \App\Models\InventoryMovement::TYPE_UNEQUIP || $movement->type === \App\Models\InventoryMovement::TYPE_DROP) {
                    if (isset($equipment[$slot]) && $equipment[$slot]->id === $movement->item_id) {
                        unset($equipment[$slot]);
                    }
                }
            }
        }

        return response()->json($equipment);
    }
}
