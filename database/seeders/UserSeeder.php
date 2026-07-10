<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update Admin User
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_protected' => true,
            ]
        );

        // Create or update Regular User
        User::firstOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Create or update Kitchen User
        User::firstOrCreate(
            ['username' => 'dapur'],
            [
                'name' => 'Kitchen User',
                'password' => Hash::make('password'),
                'role' => 'dapur',
            ]
        );

        $this->command->info('Users seeded successfully!');
    }
}
