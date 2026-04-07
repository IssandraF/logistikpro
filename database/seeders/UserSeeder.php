<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@logistik.com'],
            [
                'name' => 'Budi Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin'
            ]
        );

        User::updateOrCreate(
            ['email' => 'finance@logistik.com'],
            [
                'name' => 'Sinta Keuangan',
                'password' => Hash::make('password123'),
                'role' => 'finance'
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@logistik.com'],
            [
                'name' => 'Joko Lapangan',
                'password' => Hash::make('password123'),
                'role' => 'operator'
            ]
        );
    }
}
