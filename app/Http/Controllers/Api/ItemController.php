<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        \Illuminate\Support\Facades\Gate::authorize('viewAny', Item::class);
        return response()->json(Item::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\App\Http\Requests\StoreItemRequest $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('create', Item::class);

        $item = Item::create($request->validated());

        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $item);

        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\App\Http\Requests\UpdateItemRequest $request, Item $item)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $item);

        $item->update($request->validated());

        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        \Illuminate\Support\Facades\Gate::authorize('delete', $item);

        $item->delete();

        return response()->noContent();
    }
}
