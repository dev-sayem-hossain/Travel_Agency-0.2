<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\PackageImage;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TourPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $destinations = Destination::all();

        foreach ($destinations as $destination) {
            $packages = TourPackage::factory(rand(2, 4))->create([
                'destination_id' => $destination->id,
            ]);

            foreach ($packages as $package) {
                // Create itineraries
                for ($day = 1; $day <= $package->duration_days; $day++) {
                    Itinerary::factory()->create([
                        'tour_package_id' => $package->id,
                        'day_number' => $day,
                    ]);
                }

                // Create package images
                PackageImage::factory(rand(3, 6))->create([
                    'tour_package_id' => $package->id,
                ]);
            }
        }
    }
}
