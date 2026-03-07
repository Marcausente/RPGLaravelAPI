<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@rpg.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $players = [
            ['name' => 'Player One',   'email' => 'player1@rpg.com'],
            ['name' => 'Player Two',   'email' => 'player2@rpg.com'],
            ['name' => 'Player Three', 'email' => 'player3@rpg.com'],
        ];

        foreach ($players as $player) {
            User::create([
                'name'     => $player['name'],
                'email'    => $player['email'],
                'password' => Hash::make('password'),
                'role'     => 'player',
            ]);
        }
    }
}