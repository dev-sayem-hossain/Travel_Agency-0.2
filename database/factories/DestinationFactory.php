<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Destination>
 */
class DestinationFactory extends Factory
{
    protected $model = Destination::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->city();
        $continents = ['Asia', 'Europe', 'North America', 'South America', 'Africa', 'Oceania', 'Antarctica'];
        $countries = ['Thailand', 'Japan', 'France', 'Italy', 'Spain', 'USA', 'Canada', 'Australia', 'New Zealand', 'Brazil', 'Argentina', 'South Africa', 'Egypt', 'Morocco', 'India', 'Nepal', 'Indonesia', 'Malaysia', 'Singapore', 'Vietnam'];

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraphs(3, true),
            'image' => null, // Images can be uploaded via admin panel
            'country' => fake()->randomElement($countries),
            'continent' => fake()->randomElement($continents),
            'is_featured' => fake()->boolean(30),
        ];
    }
}
