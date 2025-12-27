<?php

namespace Database\Factories;

use App\Models\Itinerary;
use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Itinerary>
 */
class ItineraryFactory extends Factory
{
    protected $model = Itinerary::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_package_id' => TourPackage::factory(),
            'day_number' => fake()->numberBetween(1, 14),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraphs(2, true),
            'activities' => fake()->paragraph(),
            'accommodation' => fake()->company() . ' Hotel',
            'meals' => fake()->randomElement(['Breakfast', 'Breakfast & Lunch', 'All Meals', 'Breakfast & Dinner']),
        ];
    }
}
