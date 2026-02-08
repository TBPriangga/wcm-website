<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin WCM',
            'email' => 'admin@wcm.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567890',
            'role' => 'admin',
            'is_church_member' => true,
            'email_verified_at' => now(),
        ]);

        // Regular User 1
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567891',
            'address' => 'Jl. Contoh No. 123, Jakarta',
            'birth_date' => '1990-05-15',
            'birth_month' => 5,
            'birth_day' => 15,
            'role' => 'user',
            'is_baptized' => true,
            'is_church_member' => true,
            'email_verified_at' => now(),
        ]);

        // Regular User 2
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567892',
            'address' => 'Jl. Contoh No. 456, Jakarta',
            'birth_date' => '1995-08-20',
            'birth_month' => 8,
            'birth_day' => 20,
            'role' => 'user',
            'is_baptized' => true,
            'is_church_member' => true,
            'email_verified_at' => now(),
        ]);

        // User baru (belum baptis)
        User::create([
            'name' => 'Michael Chen',
            'email' => 'michael@example.com',
            'password' => Hash::make('password'),
            'phone_number' => '081234567893',
            'role' => 'user',
            'is_baptized' => false,
            'is_church_member' => true,
            'email_verified_at' => now(),
        ]);
    }
}