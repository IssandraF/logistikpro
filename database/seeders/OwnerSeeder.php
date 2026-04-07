<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Owner;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        Owner::create([
            'nama' => 'Dewi Sartika',
            'nama_bank' => 'BRI',
            'no_rek' => '541801005459537',
            'atas_nama' => 'Dewi Sartika'
        ]);
    }
}