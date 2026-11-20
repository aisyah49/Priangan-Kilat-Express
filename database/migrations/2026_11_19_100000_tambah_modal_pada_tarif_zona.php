<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tarif_zona', function (Blueprint $table) {
            // biaya modal pengiriman per kg (untuk menghitung keuntungan di laporan)
            $table->unsignedInteger('modal_per_kg')->default(0)->after('tarif_per_kg');
        });

        // nilai awal: 70% dari tarif (bisa diubah Manager di halaman Tarif Zona)
        DB::table('tarif_zona')->update(['modal_per_kg' => DB::raw('ROUND(tarif_per_kg * 0.7)')]);
    }

    public function down(): void
    {
        Schema::table('tarif_zona', function (Blueprint $table) {
            $table->dropColumn('modal_per_kg');
        });
    }
};
