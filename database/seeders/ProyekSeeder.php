<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proyek;

class ProyekSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_proyek' => 'PT. WIRA AGUNG'],
            ['nama_proyek' => 'PT. FITRA WIKA'],
            ['nama_proyek' => 'HOLDIKO'],
            ['nama_proyek' => 'BAM']
        ];

        foreach ($data as $item) {
            Proyek::create($item);
        }
    }
}