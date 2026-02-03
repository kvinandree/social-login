<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample users with different membership levels
        User::factory()->create([
            'name' => 'Beginner User',
            'email' => 'beginner@example.com',
            'membership' => 'Beginner',
        ]);

        User::factory()->create([
            'name' => 'Advance User',
            'email' => 'advance@example.com',
            'membership' => 'Advance',
        ]);

        User::factory()->create([
            'name' => 'Royal User',
            'email' => 'royal@example.com',
            'membership' => 'Royal',
        ]);

        // Seed contents
        $this->call([ContentSeeder::class]);
    }
}
