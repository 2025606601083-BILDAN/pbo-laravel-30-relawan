<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun admin dan akun relawan demo.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Relawan',
            'email' => 'admin@relawan.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Relawan Demo',
            'email' => 'relawan@relawan.id',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
