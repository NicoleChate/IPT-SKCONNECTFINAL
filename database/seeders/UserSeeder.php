<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Check if admin exists
        if (!User::where('email', 'admin@skconnect.com')->exists()) {
            User::create([
                'name' => 'Admin SK',
                'email' => 'admin@skconnect.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'barangay' => 'Barangay Sample'
            ]);
        }

        // Check if youth exists
        if (!User::where('email', 'youth@skconnect.com')->exists()) {
            User::create([
                'name' => 'Juan Dela Cruz',
                'email' => 'youth@skconnect.com',
                'password' => Hash::make('password'),
                'role' => 'youth',
                'barangay' => 'Barangay Sample'
            ]);
        }
    }
}