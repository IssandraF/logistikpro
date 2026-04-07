<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $fillable = [
        'nama_proyek'
    ];

    public function proyekLokasis()
    {
        return $this->hasMany(ProyekLokasi::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function kas()
    {
        return $this->hasMany(Kas::class);
    }
}