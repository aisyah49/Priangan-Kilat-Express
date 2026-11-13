<?php

namespace Database\Seeders;

use App\Models\User;
Use Illuminate\Database\Seeder;

class StafSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('username', 'Admin')->count() == 0) {
            User::create([
                'username' => 'Admin',
                'nama'     => 'Administrator',
                'password' => ('admin12345'),
                'user'     => 'Admin',
            ]);
        }

        if (User::where('username', 'Manager')->count() == 0) {
            User::create([
                'username' => 'Manager',
                'nama'     => 'Pak Dedi',
                'password' => ('manager12345'),
                'user'     => 'Manager',
            ]);
        }
    }
}