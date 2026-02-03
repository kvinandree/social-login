<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ResetAdminPasswordSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstWhere('email', 'admin@example.com');

        if ($admin) {
            $admin->password = Hash::make('password');
            $admin->save();
            echo "Admin password reset to 'password'.\n";
        } else {
            echo "Admin user not found.\n";
        }
    }
}
