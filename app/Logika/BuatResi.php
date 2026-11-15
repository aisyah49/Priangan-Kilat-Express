<?php

namespace App\Logika;

use App\Models\Paket;
use App\Models\ResiHarian;
Use Illuminate\Support\Facades\DB;

class BuatResi
{
    Public static function baru()
    {
        $tanggal = now()->toDateString();
        $awalan  = 'PKE-' . now()->format('ymd') . '-';

        DB::table('resi_harian')->insertOrIgnore(['tanggal' => $tanggal, 'nomor_terakhir' => 0]);

        $baris = ResiHarian::where('tanggal', $tanggal)->lockForUpdate()->first();

        $resiTerbesar = Paket::where('no_resi', 'like', $awalan . '%')->max('no_resi');
        $terbesar = 0;
        if ($resiTerbesar != null) {
            $terbesar = (int) substr($resiTerbesar, -4);
        }

        $nomor = max($baris->nomor_terakhir, $terbesar) + 1;
        $baris->nomor_terakhir = $nomor;
        $baris->save();

        return $awalan . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }
}