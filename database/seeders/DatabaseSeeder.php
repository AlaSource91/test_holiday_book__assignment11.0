<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Starting user seeding...');

        // Create Admin Users
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
        $this->command->info(' Created/Updated: ' . $admin->name . ' (admin)');

        $superadmin = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
        $this->command->info(' Created/Updated: ' . $superadmin->name . ' (admin)');

        // Create Regular Users
        $john = User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
        $this->command->info(' Created/Updated: ' . $john->name);

        $jane = User::updateOrCreate(
            ['email' => 'jane@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
        $this->command->info(' Created/Updated: ' . $jane->name);

        $test = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
        $this->command->info(' Created/Updated: ' . $test->name);

        // Create additional random users if they don't exist
        $currentUserCount = User::count();
        $desiredTotal = 15; // 5 specific users + 10 random users
        
        if ($currentUserCount < $desiredTotal) {
            $needed = $desiredTotal - $currentUserCount;
            $this->command->info("Creating $needed additional random users...");
            User::factory($needed)->create([
                'role' => 'user',
            ]);
        }

        $this->command->info('✓ Seeding completed! Total users: ' . User::count());
        $this->command->info('  - Admins: ' . User::where('role', 'admin')->count());
        $this->command->info('  - Users: ' . User::where('role', 'user')->count());
    }
}
