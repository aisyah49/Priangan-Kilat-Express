<?php

namespace Database\Seeders;

use App\Models\TarifZona;
use Illuminate\Database\Seeder;

class TarifZonaSeeder extends Seeder
{
    public function run(): void
    {
        if (TarifZona::count() == 0) {
            TarifZona::create(['zona' => 1, 'nama_zona' => 'Bandung Raya', 'tarif_per_kg' => 8000]);
            TarifZona::create(['zona' => 2, 'nama_zona' => 'Jawa Barat', 'tarif_per_kg' => 12000]);
            TarifZona::create(['zona' => 3, 'nama_zona' => 'Jawa Tengah', 'tarif_per_kg' => 20000]);
        }
    }
}
