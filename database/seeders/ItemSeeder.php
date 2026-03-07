<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // 6 weapons
        Item::factory()->count(6)->weapon()->create();

        // 3 armor body + 3 armor head
        Item::factory()->count(3)->armor('body')->create();
        Item::factory()->count(3)->armor('head')->create();

        // 6 consumables
        Item::factory()->count(6)->consumable()->create();
    }
}