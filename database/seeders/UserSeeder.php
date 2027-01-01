<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'john@example.com'],
            ['name' => 'John Doe', 'password' => 'password123'],
        );

        User::updateOrCreate(
            ['email' => 'jane@example.com'],
            ['name' => 'Jane Smith', 'password' => 'password123'],
        );

        User::updateOrCreate(
            ['email' => 'alex@example.com'],
            ['name' => 'Alex Brown', 'password' => 'password123'],
        );
    }
}
