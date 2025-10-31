<?php

namespace Database\Seeders;

use App\Models\Highscore;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HighscoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $players = [
            ['username' => 'Zezima', 'mode' => 'normal', 'multiplier' => 1.0],
            ['username' => 'Woox', 'mode' => 'normal', 'multiplier' => 0.95],
            ['username' => 'B0aty', 'mode' => 'normal', 'multiplier' => 0.90],
            ['username' => 'Skill Specs', 'mode' => 'normal', 'multiplier' => 0.85],
            ['username' => 'TheOldNite', 'mode' => 'normal', 'multiplier' => 0.80],
            ['username' => 'Iron Mammal', 'mode' => 'ironman', 'multiplier' => 0.75],
            ['username' => 'Settled', 'mode' => 'ironman', 'multiplier' => 0.70],
            ['username' => 'UIM Verf', 'mode' => 'ironman', 'multiplier' => 0.65],
            ['username' => 'Alfie', 'mode' => 'hardcore', 'multiplier' => 0.60],
            ['username' => 'Faux', 'mode' => 'hardcore', 'multiplier' => 0.55],
            ['username' => 'Sick Nerd', 'mode' => 'normal', 'multiplier' => 0.78],
            ['username' => 'Torvesta', 'mode' => 'normal', 'multiplier' => 0.72],
            ['username' => 'C Engineer', 'mode' => 'ironman', 'multiplier' => 0.68],
            ['username' => 'Solo Mission', 'mode' => 'hardcore', 'multiplier' => 0.52],
            ['username' => 'Rendi', 'mode' => 'normal', 'multiplier' => 0.88],
            ['username' => '25 Buttholes', 'mode' => 'normal', 'multiplier' => 0.82],
            ['username' => 'Boaty', 'mode' => 'ironman', 'multiplier' => 0.67],
            ['username' => 'Mmorpg', 'mode' => 'normal', 'multiplier' => 0.77],
            ['username' => 'EVScape', 'mode' => 'normal', 'multiplier' => 0.71],
            ['username' => 'Tanzoo', 'mode' => 'ironman', 'multiplier' => 0.63],
            ['username' => 'Virtoso', 'mode' => 'ironman', 'multiplier' => 0.62],
            ['username' => 'Lynx Titan', 'mode' => 'normal', 'multiplier' => 0.98],
            ['username' => 'Hexis', 'mode' => 'normal', 'multiplier' => 0.93],
            ['username' => 'Jase', 'mode' => 'hardcore', 'multiplier' => 0.58],
            ['username' => 'Autumn Elegy', 'mode' => 'normal', 'multiplier' => 0.87],
        ];

        foreach ($players as $player) {
            $mult = $player['multiplier'];

            // Calculate total level and XP
            $totalLevel = rand(1800, 2277);
            $totalXP = rand(150000000, 300000000) * $mult;

            // Combat level calculation (simplified)
            $combatLevel = rand(100, 126);

            Highscore::create([
                'username' => $player['username'],
                'mode' => $player['mode'],
                'total_xp' => $totalXP,
                'total_level' => $totalLevel,
                'combat_level' => $combatLevel,

                // Combat skills
                'attack_xp' => rand(5000000, 13034431) * $mult,
                'defence_xp' => rand(5000000, 13034431) * $mult,
                'strength_xp' => rand(5000000, 13034431) * $mult,
                'hitpoints_xp' => rand(8000000, 13034431) * $mult,
                'ranged_xp' => rand(5000000, 13034431) * $mult,
                'prayer_xp' => rand(2000000, 13034431) * $mult,
                'magic_xp' => rand(5000000, 13034431) * $mult,

                // Gathering skills
                'woodcutting_xp' => rand(2000000, 13034431) * $mult,
                'fishing_xp' => rand(2000000, 13034431) * $mult,
                'mining_xp' => rand(2000000, 13034431) * $mult,
                'hunter_xp' => rand(1000000, 13034431) * $mult,
                'farming_xp' => rand(1000000, 13034431) * $mult,

                // Artisan skills
                'cooking_xp' => rand(2000000, 13034431) * $mult,
                'fletching_xp' => rand(1000000, 13034431) * $mult,
                'firemaking_xp' => rand(1000000, 13034431) * $mult,
                'crafting_xp' => rand(1000000, 13034431) * $mult,
                'smithing_xp' => rand(1000000, 13034431) * $mult,
                'herblore_xp' => rand(1000000, 13034431) * $mult,
                'construction_xp' => rand(1000000, 13034431) * $mult,

                // Support skills
                'agility_xp' => rand(1000000, 13034431) * $mult,
                'thieving_xp' => rand(1000000, 13034431) * $mult,
                'slayer_xp' => rand(3000000, 13034431) * $mult,
                'runecraft_xp' => rand(500000, 13034431) * $mult,
            ]);
        }
    }
}
