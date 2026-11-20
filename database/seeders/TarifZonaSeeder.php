<?php

namespace Database\Seeders;

use App\Models\TarifZona;
use Illuminate\Database\Seeder;

class TarifZonaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            1 => ['Bandung Raya', 8000],
            2 => ['Jawa Barat', 12000],
            3 => ['Di luar Jawa Barat', 20000],
        ];

        foreach ($data as $zona => $isi) {
            $tarif = TarifZona::firstOrNew(['zona' => $zona]);

            $tarif->nama_zona = $isi[0];

            if (!$tarif->exists) {
                $tarif->tarif_per_kg = $isi[1];
                $tarif->modal_per_kg = (int) round($isi[1] * 0.7);
            }

            $tarif->save();
        }
    }
}
