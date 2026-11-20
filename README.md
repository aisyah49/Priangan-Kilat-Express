# Priangan Kilat Express — Sistem Ekspedisi

## 1. Ringkasan
Sistem untuk Pak Dedi, pemilik ekspedisi kecil di Bandung Raya. Pengguna: **Admin** (loket: input paket, penugasan kurir, setoran COD, data pelanggan dan kurir), **Manajer** (tarif zona, laporan, performa kurir, dashboard), **Kurir** (aplikasi Android), dan **pelanggan umum** (cek resi tanpa login). Masalah utama: pencatatan manual membuat ongkir tidak konsisten, resi ganda, uang COD tidak terlacak, dan riwayat status tidak jelas. Alur kerja: paket diterima di hub → transit → dibawa kurir (dikirim) → terkirim atau gagal kirim (maksimal 2 kali, lalu retur).

## 2. Teknologi
- Server dan web: PHP 8.3, Laravel 13, Blade (monolit), database MySQL (`db_prianganexpress`).
- Logika bisnis ditulis manual di folder `app/Logika`.
- Aplikasi Kurir (APK): *(tidak dibuat)*.

## 3. Cara menjalankan server (Windows + Laragon)
1. `composer install`
2. Salin `.env.example` menjadi `.env`, atur database (`DB_DATABASE=db_prianganexpress`), lalu isi:
   - `PUSAT_WILAYAH_URL=` alamat layanan Pusat Wilayah
   - `PUSAT_WILAYAH_API_KEY=` API key dari panitia
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan db:seed` (membuat akun Admin/Manager dan tarif zona)
6. Impor data awal CSV lewat menu **Impor Data** (login Admin).
7. `php artisan db:seed --class=DemoSeeder` (seeder data demo, dijalankan setelah impor)
8. `php artisan serve`

## 4. Akun uji
| Peran | Username | Password |
|---|---|---|
| Admin | Admin | admin12345 |
| Manajer | Manager | manager12345 |
| Kurir (APK) | *(isi)* | *(isi)* |

## 5. Letak berkas
- Migrasi: `database/migrations/`
- Impor data awal CSV: `app/Logika/ImporData.php` dan `app/Http/Controllers/ImporController.php` (menu Impor Data)
- Seeder akun dan tarif: `database/seeders/StafSeeder.php`, `TarifZonaSeeder.php`
- Seeder data demo: `database/seeders/DemoSeeder.php` — perintah: `php artisan db:seed --class=DemoSeeder`. Menyiapkan satu kurir aktif dengan tepat 20 paket Dikirim (kurir pertama yang masih kurang dari 20). Aman dijalankan ulang.

## 6. Keputusan saya ("Anda tentukan sendiri")
- **Penyimpanan harga lama:** tarif per kg saat input disimpan di paket (`tarif_per_kg_saat_input`) bersama ongkir; struk dan laporan memakai angka tersimpan, jadi perubahan tarif tidak mengubah paket lama.
- **Pembulatan berat:** dibulatkan ke atas per kg, minimal 1 kg; berat dipakai = yang terbesar antara berat aktual dan volumetrik.
- **Validasi telepon:** hanya angka, 10–15 digit, diawali 0 / 62 / +62; disimpan dalam format 08xxx.
- **Samar telepon di cek resi:** 4 digit awal + bintang + 3 digit akhir, dilakukan di server.
- **Berat aktual:** lebih dari 0 dan maksimal 1000 kg (koma desimal diterima).
- **Tertahan:** paket Transit lebih dari 3 hari ditandai (!).
- **Penanganan data CSV yang tidak rapi:**
  - Resi ganda digabung menjadi satu.
  - Paket tanpa berat diberi tanda "perlu verifikasi".
  - Nomor telepon dirapikan ke 08xxx, nama dirapikan huruf besar-kecilnya.
  - Paket impor berstatus Dikirim tidak boleh melebihi 20 per kurir; kelebihannya dijadikan Transit.
- **Layanan Pusat Wilayah mati / kota tidak dikenal:** zona diisi manual oleh Admin dan paket ditandai "zona manual". Alamat layanan dan API key disimpan di `.env`.

## 7. Lembar self-check
| No | Butir | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Input paket, resi otomatis | Ya | Admin → Input Paket → simpan; resi PKE-YYMMDD-0001, naik per hari |
| 2 | Ongkir dari zona dan berat | Ya | Berat 1,2 kg zona 1 reguler = 2 kg × 8.000 = Rp16.000; Express Rp24.000; ubah tarif, paket lama tidak berubah |
| 3 | Status berjenjang | Ya | Detail paket: loncat ditolak; Terkirim/Retur tidak bisa diubah |
| 4 | Riwayat status | Ya | Tabel Riwayat Status di detail paket |
| 5 | Gagal kirim maks 2× | Ya | Gagal ke-2 → kirim ulang  ditolak, hanya Retur |
| 6 | Penugasan, batas 20 | Ya | Penugasan Kurir → lebih dari 20 ditolak; kurir nonaktif ditolak |
| 7 | Cek resi publik | Ya | `/cek-resi` tanpa login, telepon 0812****789 |
| 8 | COD dan setoran | Ya | Biaya COD 2% min Rp2.000; Setoran COD hanya paket COD Terkirim; rekap di Laporan |
| 9 | Laporan dan hak akses | Ya | Laporan hanya Manajer; Admin ke `/manajer/laporan` → 403; tarif hanya Manajer yang bisa ubah |
| 10 | Impor CSV | Ya | Menu Impor Data: resi ganda jadi satu, tanpa berat = perlu verifikasi |
| 11 | Pusat Wilayah + fallback | Ya | Kota dikenali → zona otomatis; salahkan API key di `.env` → zona manual |
| 12 | Akun kurir (APK) | *(isi setelah APK selesai)* | |
| 13 | Kurir ubah status (APK) | *(isi setelah APK selesai)* | |
| 14 | Kurir lihat COD (APK) | *(isi setelah APK selesai)* | |

**Fitur opsional:** 
- O1 Berat volumetrik: Ya · 
- O2 Asuransi: Ya · 
- O3 Performa kurir: Ya · 
- O4 Penanda tertahan: Ya · 
- O5 Reset password email: Tidak.

## 8. Belum selesai / keterbatasan
- Aplikasi Kurir (APK), sehingga butir 12–14 belum diklaim.

## 9. Referensi dan Bantuan
- Dokumentasi resmi Laravel dan PHP.
- AI (Claude & chatgpt) dipakai sebagai asisten: menjelaskan konsep, membantu debugging, dan menyarankan kode. Semua kode saya baca dan ketik manual dan sudah di uji.
