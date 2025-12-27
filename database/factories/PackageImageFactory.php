<?php

namespace Database\Factories;

use App\Models\PackageImage;
use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PackageImage>
 */
class PackageImageFactory extends Factory
{
    protected $model = PackageImage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_package_id' => TourPackage::factory(),
            'image_path' => null, // Images can be uploaded via admin panel
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}
