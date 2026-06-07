<?php

namespace Database\Seeders;

use App\Models\ClientData;
use Illuminate\Database\Seeder;

class ClientDataSeeder extends Seeder
{
    public function run(): void
    {
        ClientData::updateOrCreate(['phone' => '089686831624'], [
            'name' => 'Pandu',
            'address' => 'Jl. Mawar No. 10, Palu',
            'point' => 900,
            'birthday_date' => '2001-01-01',
            'is_active' => true,
        ]);

        ClientData::updateOrCreate(['phone' => '081234567890'], [
            'name' => 'Rea Khansa Nabila',
            'address' => 'Jl. Melati No. 7, Palu',
            'point' => 0,
            'birthday_date' => null,
            'is_active' => true,
        ]);
    }
}
