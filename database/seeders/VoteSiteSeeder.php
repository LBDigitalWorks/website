<?php

namespace Database\Seeders;

use App\Models\VoteSite;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VoteSiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sites = [
            [
                'slug' => 'runeserver',
                'name' => 'Rune-Server',
                'enabled' => true,
                'secret' => bin2hex(random_bytes(16)),
                'cooldown_hours' => 12,
                'notes' => 'RuneServer toplist - configure your listing URL',
            ],
            [
                'slug' => 'runelocus',
                'name' => 'RuneLocus',
                'enabled' => true,
                'secret' => bin2hex(random_bytes(16)),
                'cooldown_hours' => 12,
                'notes' => 'RuneLocus toplist - supports callback verification',
            ],
            [
                'slug' => 'rspslist',
                'name' => 'RSPS-List',
                'enabled' => true,
                'secret' => bin2hex(random_bytes(16)),
                'cooldown_hours' => 12,
                'notes' => 'RSPS-List toplist',
            ],
        ];

        foreach ($sites as $site) {
            VoteSite::updateOrCreate(
                ['slug' => $site['slug']],
                $site
            );
        }

        $this->command->info('Vote sites seeded successfully!');
    }
}
