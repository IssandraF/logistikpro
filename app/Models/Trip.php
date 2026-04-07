<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'proyek_lokasi_id',
        'lokasi_kuari_id',
        'jenis_jasa_id',
        'invoice_id',
        'tanggal_muat',
        'tanggal_bongkar',
        'plat_nomor',
        'volume',
        'harga_trip',
        'harga_material',
        'total_harga',
        'bukti_do',
        'slip_pembayaran_id',
        'harga_bayar'
    ];

    public function proyekLokasi()
    {
        return $this->belongsTo(ProyekLokasi::class);
    }

    public function lokasiKuari()
    {
        return $this->belongsTo(LokasiKuari::class);
    }

    public function jenisJasa()
    {
        return $this->belongsTo(JenisJasa::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function slipPembayaran()
    {
        return $this->belongsTo(SlipPembayaran::class);
    }
}