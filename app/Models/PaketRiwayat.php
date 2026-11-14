<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRiwayat extends Model
{
    protected $table   = 'paket_riwayat';
    protected $guarded = [];
    public $timestamps = false;
    
    protected function casts(): array
    {
        return ['waktu' => 'datetime'];
    }
}
