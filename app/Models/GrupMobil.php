<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrupMobil extends Model
{
    protected $fillable = [
        'nama_grup',
        'nama_pic',
        'no_hp',
    ];

    public function pinjamanGrup()
    {
        return $this->hasOne(PinjamanGrup::class);
    }

    public function slipPembayarans()
    {
        return $this->hasMany(SlipPembayaran::class);
    }

    public function trips()
    {
        return $this->hasManyThrough(Trip::class, SlipPembayaran::class);
    }
}
