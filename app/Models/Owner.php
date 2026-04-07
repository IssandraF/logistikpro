<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $fillable = [
        'nama',
        'nama_bank',
        'no_rek',
        'atas_nama'
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}