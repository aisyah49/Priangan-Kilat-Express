<?php

namespace App\Logika;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ImporData
{
    const KOLOM = [
        'kode' => ['kode', 'kode_kurir', 'kurir_kode'],
        'nama' => ['nama', 'nama_pelanggan', 'nama_kurir'],
        'telepon' => ['telepon', 'no_telepon', 'telp', 'hp'],
        'status' => ['status'],
        'alamat' => ['alamat', 'alamat_penerima'],
        'kota' => ['kota', 'kota_tujuan'],
        'zona' => ['zona'],
        'nama_zona' => ['nama_zona'],
        'tarif_per_kg' => ['tarif_per_kg'],
        'no_resi' => ['no_resi', 'resi', 'nomor_resi'],
        'tanggal' => ['tanggal_terima', 'tgl_terima', 'tanggal'],
        'pengirim' => ['pengirim', 'nama_pengirim', 'pelanggan'],
        'nama_penerima' => ['nama_penerima', 'penerima'],
        'telepon_penerima' => ['telepon_penerima', 'telp_penerima', 'hp_penerima'],
        'berat' => ['berat_kg', 'berat'],
        'layanan' => ['layanan'],
        'kurir' => ['kode_kurir', 'kurir'],
        'nilai_cod' => ['nilai_cod'],
        'ongkir' => ['ongkir'],
    ];

    public static function baca($path)
    {
        $file = fopen($path, 'r');

        if (!$file) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $barisPertama = fgets($file);

        rewind($file);

        $pemisah = substr_count((string) $barisPertama, ';') >
            substr_count((string) $barisPertama, ',') ? ';' : ',';

        $header = fgetcsv($file, 0, $pemisah);

        if (!$header) {
            fclose($file);
            throw new \RuntimeException('Header CSV tidak ditemukan.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $header = array_map(function ($h) {
            return strtolower(trim($h));
        }, $header);

        $baris = [];
        $rusak = 0;

        while (($data = fgetcsv($file, 0, $pemisah)) !== false) {
            if (count($data) == 1 && trim($data[0]) == '') {
                continue;
            }

            if (count($data) != count($header)) {
                $rusak++;
                continue;
            }

            $baris[] = array_combine($header, $data);
        }

        fclose($file);

        return [
            'baris' => $baris,
            'rusak' => $rusak,
        ];
    }

    private static function ambil($baris, $nama)
    {
        foreach (self::KOLOM[$nama] ?? [$nama] as $alias) {
            if (isset($baris[$alias])) {
                return trim((string) $baris[$alias]);
            }
        }

        return '';
    }

    private static function statistikBaru($hasilBaca)
    {
        return [
            'dibaca' => count($hasilBaca['baris']) + $hasilBaca['rusak'],
            'diimpor' => 0,
            'ganda' => 0,
            'verifikasi' => 0,
            'dirapikan' => 0,
            'dilewati' => $hasilBaca['rusak'],
        ];
    }

    private static function statusPaket($status)
    {
        $status = strtolower(trim($status));
        $status = str_replace([' ', '-'], '_', $status);

        $alias = [
            'dalam_pengiriman' => 'dikirim',
            'selesai' => 'terkirim',
            'gagalkirim' => 'gagal_kirim',
            'gagal' => 'gagal_kirim',
        ];

        $status = $alias[$status] ?? $status;

        return isset(Paket::STATUS[$status]) ? $status : 'diterima';
    }

    private static function kurirPenuh($kurir, $kecualiResi = null)
    {
        if (!$kurir) {
            return false;
        }

        $batas = $kurir->batas_paket ?: 20;

        $query = Paket::where('kurir_id', $kurir->id)->where('status', 'dikirim');
        if ($kecualiResi) {
            $query->where('no_resi', '!=', $kecualiResi);
        }

        return $query->count() >= $batas;
    }

    private static function hitungBiaya($berat, $zona, $layanan, $nilaiCod = 0)
    {
        $tarifZona = TarifZona::where('zona', $zona)->first();

        if (!$tarifZona) {
            return null;
        }

        $tarif = $tarifZona->tarif_per_kg;

        $hasil = HitungTarif::hitung(
            (float) $berat,
            0,
            0,
            0,
            $tarif,
            $layanan,
            (int) $nilaiCod
        );

        return [
            'tarif' => $tarif,
            'ongkir' => $hasil['ongkir'],
            'berat_tertagih' => $hasil['berat_tertagih'],
            'biaya_cod' => $hasil['biaya_cod'],
        ];
    }

    public static function imporKurir($hasilBaca)
    {
        $s = self::statistikBaru($hasilBaca);

        foreach ($hasilBaca['baris'] as $b) {
            $kode = strtoupper(self::ambil($b, 'kode'));
            $namaMentah = self::ambil($b, 'nama');
            $teleponMentah = self::ambil($b, 'telepon');
            $statusMentah = strtolower(self::ambil($b, 'status'));

            if (
                $kode == '' ||
                Telepon::cekError($teleponMentah) != null
            ) {
                $s['dilewati']++;
                continue;
            }

            $nama = $namaMentah != '' ? Str::title($namaMentah) : $kode;
            $telepon = Telepon::rapikan($teleponMentah);

            if ($nama != $namaMentah || $telepon != $teleponMentah) {
                $s['dirapikan']++;
            }

            $aktif = !in_array($statusMentah, [
                'nonaktif',
                'tidak aktif',
                '0',
                'false',
            ]);

            $kurir = Kurir::where('kode', $kode)->first();

            if ($kurir) {
                $kurir->telepon = $telepon;
                $kurir->save();

                $user = User::find($kurir->user_id);

                if ($user) {
                    $user->nama = $nama;
                    $user->aktif = $aktif;
                    $user->save();
                }
            } else {
                $user = User::create([
                    'username' => $kode,
                    'nama' => $nama,
                    'password' => Hash::make(
                        env('KURIR_PASSWORD_SEMENTARA', 'Kurir12345')
                    ),
                    'user' => 'kurir',
                    'aktif' => $aktif,
                    'wajib_ganti_password' => true,
                ]);

                Kurir::create([
                    'user_id' => $user->id,
                    'kode' => $kode,
                    'telepon' => $telepon,
                ]);
            }

            $s['diimpor']++;
        }

        return $s;
    }

    public static function imporPelanggan($hasilBaca)
    {
        $s = self::statistikBaru($hasilBaca);

        foreach ($hasilBaca['baris'] as $b) {
            $namaMentah = self::ambil($b, 'nama');
            $teleponMentah = self::ambil($b, 'telepon');

            if (
                $namaMentah == '' ||
                Telepon::cekError($teleponMentah) != null
            ) {
                $s['dilewati']++;
                continue;
            }

            $nama = Str::title($namaMentah);
            $telepon = Telepon::rapikan($teleponMentah);
            $alamat = self::ambil($b, 'alamat');
            $kota = self::ambil($b, 'kota');

            if ($nama != $namaMentah || $telepon != $teleponMentah) {
                $s['dirapikan']++;
            }

            $pelanggan = Pelanggan::where('nama', $nama)
                ->where('telepon', $telepon)
                ->first();

            if ($pelanggan) {
                $pelanggan->alamat = $alamat;
                $pelanggan->kota = $kota;
                $pelanggan->save();
            } else {
                Pelanggan::create([
                    'nama' => $nama,
                    'telepon' => $telepon,
                    'alamat' => $alamat,
                    'kota' => $kota,
                ]);
            }

            $s['diimpor']++;
        }

        return $s;
    }

    public static function imporZona($hasilBaca)
    {
        $s = self::statistikBaru($hasilBaca);

        foreach ($hasilBaca['baris'] as $b) {
            $zona = (int) self::ambil($b, 'zona');
            $namaZona = self::ambil($b, 'nama_zona');
            $tarif = preg_replace('/[^0-9]/', '', self::ambil($b, 'tarif_per_kg'));

            if (
                $zona < 1 ||
                $zona > 3 ||
                $namaZona == '' ||
                $tarif == ''
            ) {
                $s['dilewati']++;
                continue;
            }

            TarifZona::updateOrCreate(
                ['zona' => $zona],
                [
                    'nama_zona' => $namaZona,
                    'tarif_per_kg' => (int) $tarif,
                ]
            );

            $s['diimpor']++;
        }

        return $s;
    }

    public static function imporPaket($hasilBaca)
    {
        $s = self::statistikBaru($hasilBaca);
        $terpilih = [];

        foreach ($hasilBaca['baris'] as $b) {
            $resi = strtoupper(self::ambil($b, 'no_resi'));

            if ($resi == '') {
                $s['dilewati']++;
                continue;
            }

            $lengkap = count(array_filter($b, function ($isi) {
                return trim((string) $isi) != '';
            }));

            if (!isset($terpilih[$resi])) {
                $terpilih[$resi] = [
                    'baris' => $b,
                    'lengkap' => $lengkap,
                ];
            } else {
                $s['ganda']++;

                if ($lengkap > $terpilih[$resi]['lengkap']) {
                    $terpilih[$resi] = [
                        'baris' => $b,
                        'lengkap' => $lengkap,
                    ];
                }
            }
        }

        foreach ($terpilih as $resi => $item) {
            $b = $item['baris'];

            try {
                $tanggal = Carbon::parse(
                    self::ambil($b, 'tanggal')
                )->toDateString();
            } catch (\Throwable $e) {
                $s['dilewati']++;
                continue;
            }

            $namaPenerima = self::ambil($b, 'nama_penerima');
            $teleponMentah = self::ambil($b, 'telepon_penerima');
            $kota = self::ambil($b, 'kota');

            if (
                $namaPenerima == '' ||
                $kota == '' ||
                Telepon::cekError($teleponMentah) != null
            ) {
                $s['dilewati']++;
                continue;
            }

            $telepon = Telepon::rapikan($teleponMentah);
            $nama = Str::title($namaPenerima);

            if ($nama != $namaPenerima || $telepon != $teleponMentah) {
                $s['dirapikan']++;
            }

            $status = self::statusPaket(self::ambil($b, 'status'));
            $layanan = strtolower(self::ambil($b, 'layanan')) == 'express'
                ? 'express'
                : 'reguler';

            $beratTeks = str_replace(',', '.', self::ambil($b, 'berat'));
            $berat = null;

            if (
                $beratTeks != '' &&
                is_numeric($beratTeks) &&
                $beratTeks > 0
            ) {
                $berat = (float) $beratTeks;
            } else {
                $s['verifikasi']++;
            }

            $zona = (int) self::ambil($b, 'zona');

            if ($zona < 1 || $zona > 3) {
                $zona = PusatWilayah::cariZona($kota);
            }

            $nilaiCod = (int) preg_replace(
                '/[^0-9]/',
                '',
                self::ambil($b, 'nilai_cod')
            );

            $cod = $nilaiCod > 0;
            $biaya = null;

            if ($berat !== null && $zona !== null) {
                $biaya = self::hitungBiaya(
                    $berat,
                    $zona,
                    $layanan,
                    $nilaiCod
                );
            }

            $ongkirCsv = preg_replace(
                '/[^0-9]/',
                '',
                self::ambil($b, 'ongkir')
            );

            $kurir = Kurir::where(
                'kode',
                strtoupper(self::ambil($b, 'kurir'))
            )->first();

            $catatanRiwayat = 'Data awal (diimpor)';
            if ($status == 'dikirim' && self::kurirPenuh($kurir, $resi)) {
                $status = 'transit';
                $kurir = null;
                $catatanRiwayat = 'Data awal (diimpor), dikembalikan ke Transit karena kurir sudah maksimal 20 paket';
                $s['verifikasi']++; 
            }

            $pengirimNama = Str::title(self::ambil($b, 'pengirim'));

            $pengirim = $pengirimNama != ''
                ? Pelanggan::where('nama', $pengirimNama)->first()
                : null;

            $paket = Paket::where('no_resi', $resi)->first();
            $baru = !$paket;

            if (!$paket) {
                $paket = new Paket();
            }

            $paket->fill([
                'no_resi' => $resi,
                'tanggal_masuk' => $tanggal,
                'pelanggan_id' => $pengirim?->id,
                'nama_penerima' => $nama,
                'telepon_penerima' => $telepon,
                'kota_tujuan' => $kota,
                'zona' => $zona,
                'berat_aktual' => $berat,
                'berat_tertagih' => $biaya['berat_tertagih'] ?? $berat,
                'perlu_verifikasi' => $berat === null,
                'layanan' => $layanan,
                'tarif_per_kg_saat_input' => $biaya['tarif'] ?? null,
                'ongkir' => $ongkirCsv != ''
                    ? (int) $ongkirCsv
                    : ($biaya['ongkir'] ?? null),
                'cod' => $cod,
                'nilai_cod' => $cod ? $nilaiCod : 0,
                'biaya_cod' => $biaya['biaya_cod'] ?? 0,
                'status' => $status,
                'kurir_id' => $kurir?->id,
                'diimpor' => true,
                'terkirim_pada' => $status == 'terkirim' ? $tanggal : null,
                'disetor_pada' => (
                    $status == 'terkirim' && $cod
                ) ? $tanggal : null,
            ]);

            $paket->save();

            if ($baru) {
                PaketRiwayat::create([
                    'paket_id' => $paket->id,
                    'waktu' => now(),
                    'status_lama' => null,
                    'status_baru' => $status,
                    'pelaku_id' => null,
                    'pelaku_peran' => 'Admin',
                    'catatan' => $catatanRiwayat,
                ]);
            }

            $s['diimpor']++;
        }

        return $s;
    }

    public static function imporPaketDikirim($hasilBaca)
    {
        $s = self::statistikBaru($hasilBaca);

        foreach ($hasilBaca['baris'] as $b) {
            $kodeKurir = strtoupper(self::ambil($b, 'kurir'));
            $namaPenerima = self::ambil($b, 'nama_penerima');
            $teleponMentah = self::ambil($b, 'telepon_penerima');
            $alamat = self::ambil($b, 'alamat');
            $kota = self::ambil($b, 'kota');
            $zona = (int) self::ambil($b, 'zona');
            $beratTeks = str_replace(',', '.', self::ambil($b, 'berat'));
            $layanan = strtolower(self::ambil($b, 'layanan'));

            if (
                $kodeKurir == '' ||
                $namaPenerima == '' ||
                $alamat == '' ||
                $kota == '' ||
                Telepon::cekError($teleponMentah) != null ||
                !is_numeric($beratTeks) ||
                $beratTeks <= 0 ||
                !in_array($layanan, ['reguler', 'express']) ||
                $zona < 1 ||
                $zona > 3
            ) {
                $s['dilewati']++;
                continue;
            }

            $kurir = Kurir::where('kode', $kodeKurir)->first();

            if (!$kurir) {
                $s['dilewati']++;
                continue;
            }

            $biaya = self::hitungBiaya(
                (float) $beratTeks,
                $zona,
                $layanan
            );

            if (!$biaya) {
                $s['dilewati']++;
                continue;
            }

            $nama = Str::title($namaPenerima);
            $telepon = Telepon::rapikan($teleponMentah);

            if ($nama != $namaPenerima || $telepon != $teleponMentah) {
                $s['dirapikan']++;
            }

            $penuh = self::kurirPenuh($kurir);
            $statusImpor = $penuh ? 'transit' : 'dikirim';

            if ($penuh) {
                $s['verifikasi']++;   
            }

            $resi = BuatResi::baru();

            $paket = Paket::create([
                'no_resi' => $resi,
                'tanggal_masuk' => now()->toDateString(),
                'pelanggan_id' => null,
                'pencatat_id' => null,
                'nama_penerima' => $nama,
                'telepon_penerima' => $telepon,
                'alamat_penerima' => $alamat,
                'kota_tujuan' => $kota,
                'zona' => $zona,
                'zona_manual' => true,
                'berat_aktual' => (float) $beratTeks,
                'berat_volumetrik' => 0,
                'berat_tertagih' => $biaya['berat_tertagih'],
                'layanan' => $layanan,
                'tarif_per_kg_saat_input' => $biaya['tarif'],
                'ongkir' => $biaya['ongkir'],
                'cod' => false,
                'nilai_cod' => 0,
                'biaya_cod' => 0,
                'status' => $statusImpor,
                'kurir_id' => $penuh ? null : $kurir->id,
                'diimpor' => true,
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'waktu' => now(),
                'status_lama' => null,
                'status_baru' => $statusImpor,
                'pelaku_id' => null,
                'pelaku_peran' => 'Admin',
                'catatan' => $penuh
                    ? 'Diimpor sebagai Transit (kurir ' . $kodeKurir . ' sudah maksimal 20 paket)'
                    : 'Paket dikirim (diimpor)',
            ]);

            $s['diimpor']++;
        }

        return $s;
    }
}