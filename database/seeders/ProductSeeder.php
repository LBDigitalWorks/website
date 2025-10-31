<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Cosmetics
            [
                'name' => 'Dragon Wings',
                'description' => 'Majestic dragon wings cosmetic override. Show off your style in-game!',
                'category' => 'cosmetics',
                'price_cents' => 999,
                'image_url' => asset('images/products/dragon-wings.png'),
                'featured' => true,
                'enabled' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Shadow Pet',
                'description' => 'A mysterious shadow companion that follows you everywhere.',
                'category' => 'cosmetics',
                'price_cents' => 1499,
                'image_url' => asset('images/products/shadow-pet.png'),
                'featured' => true,
                'enabled' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Particle Aura',
                'description' => 'Glowing particle effects that surround your character.',
                'category' => 'cosmetics',
                'price_cents' => 799,
                'image_url' => asset('images/products/particle-aura.png'),
                'featured' => false,
                'enabled' => true,
                'sort_order' => 3,
            ],

            // Boosts
            [
                'name' => 'Double XP (24h)',
                'description' => '2x experience gain for 24 hours. Perfect for leveling!',
                'category' => 'boosts',
                'price_cents' => 499,
                'image_url' => asset('images/products/double-xp.png'),
                'featured' => true,
                'enabled' => true,
                'sort_order' => 10,
            ],
            [
                'name' => 'Drop Rate Boost (12h)',
                'description' => 'Increased drop rates for 12 hours. Get those rare items!',
                'category' => 'boosts',
                'price_cents' => 599,
                'image_url' => asset('images/products/drop-boost.png'),
                'featured' => false,
                'enabled' => true,
                'sort_order' => 11,
            ],
            [
                'name' => 'Slayer Point Multiplier',
                'description' => '1.5x Slayer points for 7 days.',
                'category' => 'boosts',
                'price_cents' => 899,
                'image_url' => asset('images/products/slayer-boost.png'),
                'featured' => false,
                'enabled' => true,
                'sort_order' => 12,
            ],

            // Utility
            [
                'name' => 'Bank Space Upgrade',
                'description' => 'Unlock 100 additional bank slots permanently.',
                'category' => 'utility',
                'price_cents' => 1999,
                'image_url' => asset('images/products/bank-upgrade.png'),
                'featured' => false,
                'enabled' => true,
                'sort_order' => 20,
            ],
            [
                'name' => 'Teleport Pack',
                'description' => '50 teleports to all major locations. Saves time!',
                'category' => 'utility',
                'price_cents' => 399,
                'image_url' => asset('images/products/teleport-pack.png'),
                'featured' => false,
                'enabled' => true,
                'sort_order' => 21,
            ],
            [
                'name' => 'Name Change Token',
                'description' => 'Change your display name once.',
                'category' => 'utility',
                'price_cents' => 299,
                'image_url' => asset('images/products/name-change.png'),
                'featured' => false,
                'enabled' => true,
                'sort_order' => 22,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }

        $this->command->info('Products seeded successfully!');
    }
}
