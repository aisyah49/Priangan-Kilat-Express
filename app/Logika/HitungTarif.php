<?php

namespace App\Logika;

class HitungTarif
{
    public static function hitung($beratAktual, $panjang, $lebar, $tinggi, $tarifPerKg, $layanan, $nilaiCod, $nilaiBarang = 0)
    {
        $volumetrik = 0;
        if ($panjang > 0 && $lebar > 0 && $tinggi > 0) {
            $volumetrik = ($panjang * $lebar * $tinggi) / 6000;
        }

        $dipakai = max($beratAktual, $volumetrik);

        $tertagih = (int) ceil(round($dipakai, 4));
        if ($tertagih < 1) {
            $tertagih = 1;
        }

        $ongkir = $tertagih * $tarifPerKg;
        if ($layanan == 'express') {
            $ongkir = (int) round($ongkir * 1.5);
        }

        $biayaCod = 0;
        if ($nilaiCod > 0) {
            $biayaCod = max(2000, (int) round($nilaiCod * 0.02));
        }

        $biayaAsuransi = 0;
        if ($nilaiBarang > 0) {
            $biayaAsuransi = (int) round($nilaiBarang * 0.005);
        }

        return [
            'berat_volumetrik' => $volumetrik > 0 ? round($volumetrik, 2) : null,
            'berat_dipakai'    => $dipakai,
            'berat_tertagih'   => $tertagih,
            'ongkir'           => $ongkir,
            'biaya_cod'        => $biayaCod,
            'biaya_asuransi'   => $biayaAsuransi,
            'total'            => $ongkir + $biayaCod + $biayaAsuransi,
        ];
    }
}
