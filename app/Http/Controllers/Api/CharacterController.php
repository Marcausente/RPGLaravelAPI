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
}
