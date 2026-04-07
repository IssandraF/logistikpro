<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamanGrup extends Model
{
    protected $fillable = [
        'grup_mobil_id',
        'total_kasbon',
        'total_potongan',
        'sisa_kasbon',
    ];

    public function grupMobil()
    {
        return $this->belongsTo(GrupMobil::class);
    }
}
