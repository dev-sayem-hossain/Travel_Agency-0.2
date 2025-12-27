<?php

namespace Database\Factories;

use App\Models\Testimonial;
use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Testimonial>
 */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'designation' => fake()->jobTitle(),
            'testimonial' => fake()->paragraphs(2, true),
            'rating' => fake()->numberBetween(4, 5),
            'image' => null, // Images can be uploaded via admin panel
            'tour_package_id' => TourPackage::factory(),
            'is_featured' => fake()->boolean(30),
            'is_approved' => true,
        ];
    }
}
