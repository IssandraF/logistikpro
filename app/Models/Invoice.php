<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'nama_invoice',
        'tanggal_invoice',
        'proyek_id',
        'owner_id',
        'jenis_jasa_id',
        'total_kubikasi',
        'total_harga',
        'status',
        'catatan',
        'is_potong_material',
        'total_potongan',
        'nama_ttd',
        'kepada_custom'
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function jenisJasa()
    {
        return $this->belongsTo(JenisJasa::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    public function quarryPrices()
    {
        return $this->hasMany(InvoiceQuarryPrice::class);
    }
}