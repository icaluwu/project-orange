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
        // Admin User
        User::factory()->create([
            'name' => 'Admin IcalCafe',
            'email' => 'admin@icalcafe.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}
