<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create or update regular user
        User::updateOrCreate(
            ['email' => 'muthomieverton@gmail.com'],
            [
                'name' => 'Regular User',
                'password' => bcrypt('123456789'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        // Create or update admin user
        User::updateOrCreate(
            ['email' => 'avedriller@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('987654321'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
