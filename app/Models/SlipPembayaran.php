<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlipPembayaran extends Model
{
    protected $fillable = [
        'nomor_slip',
        'tanggal',
        'grup_mobil_id',
        'owner_id',
        'total_trip_ongkos',
        'potongan_kasbon',
        'potongan_material',
        'total_bersih_dibayar',
        'sisa_kasbon_setelah_bayar',
        'status',
    ];

    public function grupMobil()
    {
        return $this->belongsTo(GrupMobil::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function kasbonMutasi()
    {
        return $this->hasOne(KasbonMutasi::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
