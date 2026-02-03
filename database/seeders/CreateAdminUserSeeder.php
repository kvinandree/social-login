<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure royal user is not admin
        DB::table('users')->where('email', 'royal@example.com')->update(['is_admin' => false]);

        // Create a dedicated admin user (if it doesn't exist)
        $admin = User::firstWhere('email', 'admin@example.com');

        if (! $admin) {
            User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'membership' => 'Royal',
                'is_admin' => true,
            ]);
        } else {
            $admin->is_admin = true;
            $admin->save();
        }
    }
}
