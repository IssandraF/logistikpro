<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceQuarryPrice extends Model
{
    protected $fillable = [
        'invoice_id', 
        'lokasi_kuari_id', // Diperbarui
        'harga_material_override', 
        'jumlah_trip'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function lokasiKuari()
    {
        // Sesuaikan dengan nama Model Kuari Anda yang sebenarnya
        return $this->belongsTo(LokasiKuari::class, 'lokasi_kuari_id');
    }
}