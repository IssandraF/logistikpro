<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisJasa extends Model
{
    protected $fillable = [
        'nama_js'
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}