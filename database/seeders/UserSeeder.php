<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'adminunuja@gmail.com'],
            ['name' => 'Admin UNUJA', 'password' => Hash::make('123456'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'userunuja@gmail.com'],
            ['name' => 'User UNUJA', 'password' => Hash::make('123456'), 'role' => 'user']
        );
    }
}
