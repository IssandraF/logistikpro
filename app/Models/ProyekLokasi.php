<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyekLokasi extends Model
{
    protected $fillable = [
        'proyek_id',
        'lokasi_proyek_id',
        'jenis_jasa_id',
        'harga_trip_default',
        'aktif'
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function lokasiProyek()
    {
        return $this->belongsTo(LokasiProyek::class);
    }

    public function jenisJasa()
    {
        return $this->belongsTo(JenisJasa::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}