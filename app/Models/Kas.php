<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kas extends Model
{
    protected $table = 'kas';

    protected $fillable = [
        'jenis',
        'proyek_id',
        'lokasi_kuari_id',
        'slip_pembayaran_id',
        'nominal',
        'keterangan',
        'tanggal'
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function lokasiKuari()
    {
        return $this->belongsTo(LokasiKuari::class);
    }
}