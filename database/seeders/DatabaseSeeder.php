<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@travel.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'is_admin' => true,
                'phone' => '+1234567890',
            ]
        );

        // Create regular user
        User::firstOrCreate(
            ['email' => 'user@travel.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'is_admin' => false,
                'phone' => '+1234567891',
            ]
        );

        // Create additional users
        User::factory(8)->create();

        // Seed destinations and packages
        $this->call([
            DestinationSeeder::class,
            TourPackageSeeder::class,
        ]);

        // Create blogs
        Blog::factory(15)->create();

        // Create testimonials
        Testimonial::factory(20)->create();
    }
}