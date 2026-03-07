<?php

namespace Database\Seeders;

use App\Models\Character;
use App\Models\User;
use Illuminate\Database\Seeder;

class CharacterSeeder extends Seeder
{
    public function run(): void
    {
        $players = User::where('role', 'player')->get();

        // 2 personajes por cada player → 6 en total
        foreach ($players as $player) {
            Character::factory()->count(2)->create([
                'user_id' => $player->id,
            ]);
        }
    }
}