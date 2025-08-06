<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([

            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'admin',
                'address' => '123 Admin St.',
                'phone' => '1234567890',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Pro User',
                'email' => 'pro@pro.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'pro',
                'address' => '456 Pro St.',
                'phone' => '9876543210',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Regular User',
                'email' => 'user@user.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'user',
                'address' => '789 User St.',
                'phone' => '1122334455',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Extra Users
            [
                'name' => 'User One',
                'email' => 'user1@example.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'user',
                'address' => '12 Green St.',
                'phone' => '2223334444',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'User Two',
                'email' => 'user2@example.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'user',
                'address' => '34 Blue St.',
                'phone' => '3334445555',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Providers
            [
                'name' => 'Provider One',
                'email' => 'provider1@example.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'pro',
                'address' => '91 Service Rd.',
                'phone' => '4445556666',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Provider Two',
                'email' => 'provider2@example.com',
                'photo' => null,
                'password' => Hash::make('12345678'),
                'otp' => null,
                'otp_expiry' => null,
                'role' => 'pro',
                'address' => '88 Help Ave.',
                'phone' => '5556667777',
                'language' => 'English',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
