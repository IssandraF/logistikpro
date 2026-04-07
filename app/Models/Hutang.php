<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hutang extends Model
{
    protected $fillable = [
        'lokasi_kuari_id',
        'total_hutang',
        'total_pembayaran',
        'sisa_hutang'
    ];

    public function lokasiKuari()
    {
        return $this->belongsTo(LokasiKuari::class);
    }
}