<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@rda.com',
            'password' => Hash::make('admin123'),
            'referral_code' => 'ADMIN01',
            'sponsor_id' => null,
            'wallet_balance' => 0,
            'is_admin' => 1,
        ]);
    }
}
