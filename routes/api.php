<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CharacterController;

use App\Http\Controllers\Api\ItemController;

use App\Http\Controllers\Api\AuthController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('characters', CharacterController::class);
    Route::get('/characters/{character}/inventory', [CharacterController::class, 'inventory']);
    Route::get('/characters/{character}/equipment', [CharacterController::class, 'equipment']);

    Route::apiResource('items', ItemController::class);

    Route::post('/inventory-movements', [\App\Http\Controllers\Api\InventoryMovementController::class, 'store']);
});
