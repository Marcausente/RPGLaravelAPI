<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryMovementRequest;
use App\Models\ActionLog;
use App\Models\Character;
use App\Models\InventoryMovement;

class InventoryMovementController extends Controller
{
    public function store(StoreInventoryMovementRequest $request)
    {
        $validated = $request->validated();
        
        $character = Character::findOrFail($validated['character_id']);
        
        \Illuminate\Support\Facades\Gate::authorize('update', $character);

        $movement = InventoryMovement::create(array_merge($validated, [
            'executed_at' => now(),
        ]));

        ActionLog::create([
            'action' => 'inventory_movement',
            'user_id' => $request->user()->id,
            'character_id' => $movement->character_id,
            'item_id' => $movement->item_id,
            'metadata' => ['type' => $movement->type],
        ]);

        return response()->json($movement, 201);
    }
}
