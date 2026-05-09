<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@foursquare.in'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin@1234'),
                'role'     => 'admin',
            ]
        );

        // Operator account
        User::updateOrCreate(
            ['email' => 'operator@foursquare.in'],
            [
                'name'     => 'Operator',
                'password' => Hash::make('operator@1234'),
                'role'     => 'operator',
            ]
        );
    }
}
