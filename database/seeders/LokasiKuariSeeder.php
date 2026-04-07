<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LokasiKuari;

class LokasiKuariSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_lokasi' => 'HAMKA',
                'harga_material_default' => 680000,
                'aktif' => true
            ],
            [
                'nama_lokasi' => 'KM 18',
                'harga_material_default' => 680000,
                'aktif' => true
            ]
        ];

        foreach ($data as $item) {
            LokasiKuari::create($item);
        }
    }
}