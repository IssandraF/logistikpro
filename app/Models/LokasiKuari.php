<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiKuari extends Model
{
    protected $fillable = [
        'nama_lokasi',
        'harga_material_default',
        'aktif'
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function hutang()
    {
        return $this->hasOne(Hutang::class);
    }

    public function kas()
    {
        return $this->hasMany(Kas::class);
    }
}