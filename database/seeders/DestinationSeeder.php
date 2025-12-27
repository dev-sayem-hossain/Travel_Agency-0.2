<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Bali, Indonesia',
                'slug' => 'bali-indonesia',
                'description' => 'Experience the tropical paradise of Bali with its stunning beaches, ancient temples, and vibrant culture.',
                'country' => 'Indonesia',
                'continent' => 'Asia',
                'is_featured' => true,
            ],
            [
                'name' => 'Paris, France',
                'slug' => 'paris-france',
                'description' => 'The City of Light offers world-class museums, iconic landmarks, and exquisite cuisine.',
                'country' => 'France',
                'continent' => 'Europe',
                'is_featured' => true,
            ],
            [
                'name' => 'Tokyo, Japan',
                'slug' => 'tokyo-japan',
                'description' => 'Discover the perfect blend of traditional culture and modern innovation in Tokyo.',
                'country' => 'Japan',
                'continent' => 'Asia',
                'is_featured' => true,
            ],
            [
                'name' => 'Santorini, Greece',
                'slug' => 'santorini-greece',
                'description' => 'Stunning sunsets, white-washed buildings, and crystal-clear waters await in Santorini.',
                'country' => 'Greece',
                'continent' => 'Europe',
                'is_featured' => true,
            ],
            [
                'name' => 'New York, USA',
                'slug' => 'new-york-usa',
                'description' => 'The city that never sleeps offers endless entertainment, dining, and cultural experiences.',
                'country' => 'USA',
                'continent' => 'North America',
                'is_featured' => true,
            ],
            [
                'name' => 'Dubai, UAE',
                'slug' => 'dubai-uae',
                'description' => 'Luxury shopping, ultramodern architecture, and a vibrant nightlife scene.',
                'country' => 'UAE',
                'continent' => 'Asia',
                'is_featured' => false,
            ],
            [
                'name' => 'Sydney, Australia',
                'slug' => 'sydney-australia',
                'description' => 'Beautiful harbor, iconic Opera House, and stunning beaches make Sydney unforgettable.',
                'country' => 'Australia',
                'continent' => 'Oceania',
                'is_featured' => false,
            ],
            [
                'name' => 'Machu Picchu, Peru',
                'slug' => 'machu-picchu-peru',
                'description' => 'Ancient Incan citadel set high in the Andes Mountains, a UNESCO World Heritage site.',
                'country' => 'Peru',
                'continent' => 'South America',
                'is_featured' => true,
            ],
        ];

        foreach ($destinations as $destination) {
            Destination::firstOrCreate(
                ['slug' => $destination['slug']],
                $destination
            );
        }

        // Create additional random destinations (only if we don't have many already)
        if (Destination::count() < 15) {
            Destination::factory(12)->create();
        }
    }
}
