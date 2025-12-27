<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TourPackage>
 */
class TourPackageFactory extends Factory
{
    protected $model = TourPackage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);
        $difficulty = ['Easy', 'Moderate', 'Hard'];
        $highlights = [
            ['Scenic Views', 'Cultural Experience', 'Local Cuisine'],
            ['Adventure Activities', 'Wildlife Safari', 'Photography'],
            ['Historical Sites', 'Beach Relaxation', 'Shopping'],
        ];
        $inclusions = [
            'Accommodation',
            'Meals (Breakfast, Lunch, Dinner)',
            'Transportation',
            'Tour Guide',
            'Entrance Fees',
        ];
        $exclusions = [
            'International Flights',
            'Travel Insurance',
            'Personal Expenses',
            'Tips',
        ];

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraphs(5, true),
            'short_description' => fake()->sentence(10),
            'destination_id' => Destination::factory(),
            'price' => fake()->randomFloat(2, 500, 5000),
            'duration_days' => fake()->numberBetween(3, 14),
            'max_people' => fake()->numberBetween(10, 30),
            'difficulty_level' => fake()->randomElement($difficulty),
            'main_image' => null, // Images can be uploaded via admin panel
            'is_featured' => fake()->boolean(30),
            'is_active' => true,
            'highlights' => fake()->randomElement($highlights),
            'inclusions' => $inclusions,
            'exclusions' => $exclusions,
        ];
    }
}
