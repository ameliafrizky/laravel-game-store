<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run()
    {
        $games = [
            [
                'title' => 'Hay Day',
                'description' => 'Build your farm from the ground up and turn a simple plot of land into a thriving business in this smash hit farming game!',
                'price' => 100.00,
                'developer' => 'Supercell',
                'version' => '1.58.120',
                'is_active' => true,
            ],
            [
                'title' => 'Cooking Mama',
                'description' => 'Cook delicious dishes from around the world with Mama\'s guidance! Over 100 recipes to master.',
                'price' => 5000.00,
                'developer' => 'Office Create Corp',
                'version' => '2.4.1',
                'is_active' => true,
            ],
            [
                'title' => 'Baby Hazel',
                'description' => 'Join Baby Hazel in her daily activities, adventures, and learning experiences. Perfect for kids and families!',
                'price' => 2000.00,
                'developer' => 'Axis Entertainment',
                'version' => '3.7.8',
                'is_active' => true,
            ],
            [
                'title' => 'Dragon City',
                'description' => 'Breed, collect, and train epic dragons! Build your city in the clouds and battle with players worldwide.',
                'price' => 150.00,
                'developer' => 'Social Point',
                'version' => '17.9.2',
                'is_active' => true,
            ],
            [
                'title' => 'Plants vs Zombies',
                'description' => 'Defend your home from zombie invasion using an arsenal of plants with unique abilities and powers.',
                'price' => 299.99,
                'developer' => 'PopCap Games',
                'version' => '3.2.1',
                'is_active' => true,
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }

        $this->command->info('🎮 Sample games created successfully!');
    }
}