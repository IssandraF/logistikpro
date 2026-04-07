<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiProyek extends Model
{
    protected $fillable = [
        'nama_lokasi',
        'alamat'
    ];

    public function proyekLokasis()
    {
        return $this->hasMany(ProyekLokasi::class);
    }
}