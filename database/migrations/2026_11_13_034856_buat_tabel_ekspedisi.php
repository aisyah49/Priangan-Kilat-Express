
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel kurir
        Schema::create('kurir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('kode', 10)->unique();
            $table->string('telepon', 20);
            $table->unsignedTinyInteger('batas_paket')->default(20);
            $table->timestamps();
        });

        // Tabel pelanggan
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('telepon', 20);
            $table->timestamps();
            $table->unique(['nama', 'telepon']);
        });

        // Tabel tarif zona
        Schema::create('tarif_zona', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('zona')->unique();
            $table->string('nama_zona', 50);
            $table->unsignedInteger('tarif_per_kg');
            $table->foreignId('diubah_oleh')->nullable()->constrained('users');
            $table->timestamps();
        });

        // Tabel resi harian
        Schema::create('resi_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->unsignedInteger('nomor_terakhir')->default(0);
        });

        // Tabel paket
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->string('no_resi', 20)->unique();
            $table->date('tanggal_masuk')->index();
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggan');
            $table->foreignId('pencatat_id')->nullable()->constrained('users');
            $table->string('nama_penerima', 100);
            $table->string('telepon_penerima', 20);
            $table->string('alamat_penerima')->nullable();
            $table->string('kota_tujuan', 100);
            $table->unsignedTinyInteger('zona')->nullable();
            $table->boolean('zona_manual')->default(false);
            $table->decimal('berat_aktual', 8, 2)->nullable();
            $table->decimal('panjang', 8, 2)->nullable();
            $table->decimal('lebar', 8, 2)->nullable();
            $table->decimal('tinggi', 8, 2)->nullable();
            $table->decimal('berat_volumetrik', 8, 2)->nullable();
            $table->unsignedInteger('berat_tertagih')->nullable();
            $table->boolean('perlu_verifikasi')->default(false);
            $table->string('layanan', 10)->default('reguler');
            $table->unsignedInteger('tarif_per_kg_saat_input')->nullable();
            $table->unsignedBigInteger('ongkir')->nullable();
            $table->boolean('cod')->default(false);
            $table->unsignedBigInteger('nilai_cod')->default(0);
            $table->unsignedBigInteger('biaya_cod')->default(0);
            $table->unsignedBigInteger('nilai_barang')->nullable();
            $table->boolean('asuransi')->default(false);
            $table->unsignedBigInteger('biaya_asuransi')->default(0);
            $table->string('status', 20)->default('diterima')->index();
            $table->foreignId('kurir_id')->nullable()->constrained('kurir');
            $table->unsignedTinyInteger('jumlah_gagal_kirim')->default(0);
            $table->dateTime('terkirim_pada')->nullable();
            $table->dateTime('disetor_pada')->nullable();
            $table->foreignId('disetor_oleh')->nullable()->constrained('users');
            $table->boolean('diimpor')->default(false);
            $table->timestamps();
        });

        // Tabel riwayat paket
        Schema::create('paket_riwayat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_id')->constrained('paket')->cascadeOnDelete();
            $table->dateTime('waktu');
            $table->string('status_lama', 20)->nullable();
            $table->string('status_baru', 20);
            $table->foreignId('pelaku_id')->nullable()->constrained('users');
            $table->string('pelaku_peran', 10);
            $table->string('catatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_riwayat');
        Schema::dropIfExists('paket');
        Schema::dropIfExists('resi_harian');
        Schema::dropIfExists('tarif_zona');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('kurir');
    }
};
