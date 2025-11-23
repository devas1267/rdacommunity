<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         // Create Admin Account
    User::create([
        'name'              => 'Admin',
        'email'             => 'admin@rda.com',
        'email_verified_at' => now(),
        'password'          => Hash::make('admin123'),
        'remember_token'    => Str::random(10),
        'referral_code'     => 'ADMIN01',
        'sponsor_id'        => null,
        'is_admin'          => 1,
    ]);

    // Create Test Member
    User::create([
        'name'              => 'Test User',
        'email'             => 'test@example.com',
        'email_verified_at' => now(),
        'password'          => Hash::make('password'),
        'remember_token'    => Str::random(10),
        'referral_code'     => 'TEST01',
        'sponsor_id'        => null,
        'is_admin'          => 0,
    ]);
               
    }
}
