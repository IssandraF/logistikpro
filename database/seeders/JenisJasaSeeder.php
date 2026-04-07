<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisJasa;

class JenisJasaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_js' => 'Upah Gendong'],
            ['nama_js' => 'CBM']
        ];

        foreach ($data as $item) {
            JenisJasa::create($item);
        }
    }
}