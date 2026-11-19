<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifZona extends Model
{
    protected $table   = 'tarif_zona';
    protected $guarded = [];

    public function pengubah()
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
