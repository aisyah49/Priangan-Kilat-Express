<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Logika\HitungTarif;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Kurir::with('user')->orderBy('kode')->get() as $k) {
            if ($k->user->aktif && $k->jumlahDikirim() == 20) {
                $this->command->info('Kurir ' . $k->kode . ' sudah membawa 20 paket Dikirim. Tidak ada yang ditambah.');
                return;
            }
        }
        $kurir = null;
        foreach (Kurir::with('user')->orderBy('kode')->get() as $k) {
            if ($k->user->aktif && $k ->jumlahDikirim() < 20) {
                $kurir = $k;
                break;
            } 
        }
        if ($kurir == null) {
            $this->command->error('Tidak ada kurir aktif yang cocok. Jalakan impor kurir dulu.');
            return;
        }

        $admin     = User::where('user', 'admin')->first();
        $pelanggan = Pelanggan::first();
        if ($pelanggan == null) {
            $this->command->error('Belum ada pelanggan. Jalankan impor pelanggan dulu.');
            return;
        }

        $tarif = TarifZona::where('zona', 1)->first()->tarif_per_kg;
        $hitung = HitungTarif::hitung(1, 0, 0, 0, $tarif, 'reguler', 0, 0);

        $butuh = 20 - $kurir->jumlahDikirim();
        $nomor = 9000;

        while ($butuh > 0) {
            $nomor++;
            $resi = 'PKE-261101-' . $nomor;
            if (Paket::where('no_resi', $resi)->count() > 0) {
                continue;
            }

            $paket = Paket::create([
                'no_resi' => $resi,
                'tanggal_masuk' => '2026-11-01',
                'pelanggan_id' => $pelanggan->id,
                'pencatat_id' => $admin->id,
                'nama_penerima' => 'Penerima Demo' . $nomor,
                'telepon_penerima' => '081200000' . substr($nomor, -3),
                'kota_tujuan' => 'Bandung',
                'zona' => 1,
                'berat_tertagih' => $hitung['berat_tertagih'],
                'layanan' => 'reguler',
                'tarif_per_kg_saat_input' => $tarif,
                'ongkir' => $hitung['ongkir'],
                'status' => 'dikirim',
                'kurir_id' => $kurir->id,
            ]);

            $lama = null;
            foreach (['diterima', 'transit', 'dikirim'] as $baru) {
                PaketRiwayat::create([
                    'paket_id' => $paket->id,
                    'waktu' => now(),
                    'status_lama' => $lama,
                    'status_baru' => $baru,
                    'pelaku_id' => $admin->id,
                    'pelaku_peran' => 'admin',
                    'catatan' => 'Data demo',
                ]);
                $lama = $baru;
            }

            $butuh--;
        }
        $this->command->info('Kurir'. $kurir->kode .  'Kini membawa 20 paket Dikirim.');
    }
}