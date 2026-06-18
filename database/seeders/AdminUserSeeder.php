<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'bagumasimonpeter33@gmail.com',
            'password' => Hash::make('918877luis'),
            'role' => 'admin',
        ]);
    }
}