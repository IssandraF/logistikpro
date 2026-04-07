<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasbonMutasi extends Model
{
    protected $fillable = [
        'grup_mobil_id',
        'tanggal',
        'jenis',
        'nominal',
        'keterangan',
        'slip_pembayaran_id',
        'owner_id',
        'bukti_transfer',
    ];

    public function grupMobil()
    {
        return $this->belongsTo(GrupMobil::class);
    }

    public function slipPembayaran()
    {
        return $this->belongsTo(SlipPembayaran::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
