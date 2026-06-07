<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'nafri@gmail.com'], [
            'name' => 'Nafri',
            'pin' => Hash::make('123456'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '085245704809',
        ]);

        User::updateOrCreate(['email' => 'oliver@gmail.com'], [
            'name' => 'Oliver',
            'pin' => Hash::make('123654'),
            'role' => 'user',
            'is_active' => true,
            'phone' => '0895411898900',
        ]);
    }
}
