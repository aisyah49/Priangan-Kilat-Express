<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurir extends Model
{
    protected $table   = 'kurir';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jumlahDikirim() 
    {
        return Paket::where('kurir_id', $this->id)->where('status', 'dikirim')->count();
    }
}
