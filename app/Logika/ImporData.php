<?php

namespace App\Logika;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ImporData
{
    private const KOLOM = [
        'kode' => ['kode', 'kode_kurir', 'kurir_kode'],
        'nama' => ['nama', 'nama_pelanggan', 'nama_kurir'],
        'telepon' => ['telepon', 'no_telepon', 'telp', 'hp'],
        'no_resi' => ['resi', 'no_resi', 'nomor_resi'],
        'tanggal' => ['tanggal_terima', 'tgl_terima', 'tanggal', 'tanggal_masuk'],
        'pengirim' => ['pengirim', 'nama_pengirim', 'pelanggan'],
        'nama_penerima' => ['nama_penerima', 'penerima'],
        'telepon_penerima' => ['telepon_penerima', 'telp_penerima', 'hp_penerima'],
        'kota' => ['kota', 'kota_tujuan'],
        'berat' => ['berat', 'berat_kg', 'berat_aktual'],
        'layanan' => ['layanan'],
        'status' => ['status'],
        'kurir' => ['kurir', 'kode_kurir'],
        'cod' => ['cod'],
        'nilai_cod' => ['nilai_cod'],
        'ongkir' => ['ongkir'],
        'zona' => ['zona'],
    ];

    // Membaca file CSV
    public static function baca(string $path): array
    {
        $file = fopen($path, 'r');

        if (!$file) {
            return [
                'baris' => [],
                'rusak' => 0
            ];
        }

        $first = fgets($file);

        if ($first === false) {
            fclose($file);

            return [
                'baris' => [],
                'rusak' => 0
            ];
        }

        rewind($file);

        // Menentukan pemisah CSV
        $delimiter = substr_count($first, ';') > substr_count($first, ',')
            ? ';'
            : ',';

        $header = fgetcsv($file, 0, $delimiter);

        if (!$header) {
            fclose($file);

            return [
                'baris' => [],
                'rusak' => 0
            ];
        }

        // Menghilangkan BOM jika ada
        $header[0] = preg_replace(
            '/^\xEF\xBB\xBF/',
            '',
            (string) $header[0]
        );

        $header = array_map(
            fn($h) => strtolower(trim((string) $h)),
            $header
        );

        $rows = [];
        $bad = 0;

        while (($data = fgetcsv($file, 0, $delimiter)) !== false) {
            if (count($data) === 1 && trim((string) $data[0]) === '') {
                continue;
            }

            if (count($data) !== count($header)) {
                $bad++;
                continue;
            }

            $rows[] = array_combine($header, $data);
        }

        fclose($file);

        return [
            'baris' => $rows,
            'rusak' => $bad
        ];
    }

    // Mengambil nilai berdasarkan nama kolom
    private static function ambil(array $row, string $key): string
    {
        foreach (self::KOLOM[$key] as $alias) {
            if (array_key_exists($alias, $row)) {
                return trim((string) $row[$alias]);
            }
        }

        return '';
    }

    // Menyiapkan jumlah hasil impor
    private static function statistik(array $read): array
    {
        return [
            'dibaca' => count($read['baris']) + $read['rusak'],
            'diimpor' => 0,
            'ganda' => 0,
            'verifikasi' => 0,
            'dirapikan' => 0,
            'dilewati' => $read['rusak']
        ];
    }

    
    public static function imporKurir(array $read): array
    {
        $s = self::statistik($read);

        oreach ($read['baris'] as $row) {
            $kode = strtoupper(self::ambil($row, 'kode'));
            $namaAsli = self::ambil($row, 'nama');
            $teleponAsli = self::ambil($row, 'telepon');
            $statusAsli = strtolower(trim(self::ambil($row, 'status')));

            if (
                !preg_match('/^KUR-[0-9]{2,}$/', $kode) ||
                $namaAsli === '' ||
                Telepon::cekError($teleponAsli) !== null ||
                !in_array($statusAsli, ['aktif', 'nonaktif'])
            ) {
                $s['dilewati']++;
                continue;
            }

            $nama = Str::title($namaAsli);
            $telepon = Telepon::rapikan($teleponAsli);
            $aktif = $statusAsli === 'aktif';

            if ($nama !== $namaAsli || $telepon !== $teleponAsli) {
                $s['dirapikan']++;
            }

            $kurir = Kurir::with('user')
                ->where('kode', $kode)
                ->first();

            if ($kurir) {
                $user = $kurir->user;

                $user->nama = $nama;
                $user->aktif = $aktif;
                $user->save();

                $kurir->telepon = $telepon;
                $kurir->save();

                $s['diimpor']++;
                continue;
            }

            $user = User::where('username', $kode)->first();

            if ($user && $user->user !== 'kurir') {
                $s['dilewati']++;
                continue;
            }

            if (!$user) {
                $user = User::create([
                    'username' => $kode,
                    'nama' => $nama,
                    'password' => env(
                        'KURIR_PASSWORD_SEMENTARA',
                        'Kurir12345'
                    ),
                    'user' => 'kurir',
                    'aktif' => $aktif,
                    'wajib_ganti_password' => true,
                ]);
            } else {
                $user->nama = $nama;
                $user->aktif = $aktif;
                $user->save();
            }

            Kurir::create([
                'user_id' => $user->id,
                'kode' => $kode,
                'telepon' => $telepon,
            ]);

            $s['diimpor']++;
        }

        return $s;
    }


    // IMPOR DATA PELANGGAN
    public static function imporPelanggan(array $read): array
    {
        $s = self::statistik($read);

        foreach ($read['baris'] as $row) {
            $rawName = self::ambil($row, 'nama');
            $rawPhone = self::ambil($row, 'telepon');

            if (
                $rawName === '' ||
                Telepon::cekError($rawPhone) !== null
            ) {
                $s['dilewati']++;
                continue;
            }

            $name = Str::title($rawName);
            $phone = Telepon::rapikan($rawPhone);

            if (
                $name !== $rawName ||
                $phone !== $rawPhone
            ) {
                $s['dirapikan']++;
            }

            Pelanggan::firstOrCreate([
                'nama' => $name,
                'telepon' => $phone
            ]);

            $s['diimpor']++;
        }

        return $s;
    }

    // IMPOR DATA PAKET HISTORIS
    public static function imporPaket(array $read): array
    {
        $s = self::statistik($read);
        $selected = [];

        // Menggabungkan nomor resi yang sama
        foreach ($read['baris'] as $row) {
            $resi = strtoupper(self::ambil($row, 'no_resi'));

            if ($resi === '') {
                $s['dilewati']++;
                continue;
            }

            $complete = count(
                array_filter(
                    $row,
                    fn($v) => trim((string) $v) !== ''
                )
            );

            if (!isset($selected[$resi])) {
                $selected[$resi] = [
                    'row' => $row,
                    'complete' => $complete
                ];
            } else {
                $s['ganda']++;

                if ($complete > $selected[$resi]['complete']) {
                    $selected[$resi] = [
                        'row' => $row,
                        'complete' => $complete
                    ];
                }
            }
        }

        foreach ($selected as $resi => $item) {
            $row = $item['row'];

            // Memeriksa tanggal
            try {
                $date = Carbon::parse(
                    self::ambil($row, 'tanggal')
                )->toDateString();
            } catch (\Throwable $e) {
                $s['dilewati']++;
                continue;
            }

            $recipient = self::ambil($row, 'nama_penerima');
            $city = self::ambil($row, 'kota');
            $rawRecipientPhone = self::ambil(
                $row,
                'telepon_penerima'
            );

            if (
                $recipient === '' ||
                $city === '' ||
                Telepon::cekError($rawRecipientPhone) !== null
            ) {
                $s['dilewati']++;
                continue;
            }

            $recipientPhone = Telepon::rapikan(
                $rawRecipientPhone
            );

            if (
                Str::title($recipient) !== $recipient ||
                $recipientPhone !== $rawRecipientPhone
            ) {
                $s['dirapikan']++;
            }

            // Memeriksa status paket
            $status = strtolower(
                str_replace(
                    [' ', '-'],
                    '_',
                    self::ambil($row, 'status')
                )
            );

            if (!array_key_exists($status, Paket::STATUS)) {
                $status = 'diterima';
                $s['dirapikan']++;
            }

            // Jenis layanan
            $service = strtolower(
                self::ambil($row, 'layanan')
            ) === 'express'
                ? 'express'
                : 'reguler';

            // Berat paket
            $weightText = str_replace(
                ',',
                '.',
                self::ambil($row, 'berat')
            );

            $weight = is_numeric($weightText) &&
                (float) $weightText > 0
                ? (float) $weightText
                : null;

            if ($weight === null) {
                $s['verifikasi']++;
            }

            // Zona tujuan
            $zone = (int) self::ambil($row, 'zona');

            if ($zone < 1 || $zone > 3) {
                $zone = PusatWilayah::cariZona($city);
            }

            // COD
            $codValue = (int) preg_replace(
                '/[^0-9]/',
                '',
                self::ambil($row, 'nilai_cod')
            );

            $codText = strtolower(
                self::ambil($row, 'cod')
            );

            $cod = in_array(
                $codText,
                ['1', 'ya', 'yes', 'y', 'true'],
                true
            ) || $codValue > 0;

            $codFee = ($cod && $codValue > 0)
                ? max(2000, (int) round($codValue * 0.02))
                : 0;

            $charged = $weight !== null
                ? round($weight, 2)
                : null;

            $tariff = null;
            $shipping = null;

            // Menggunakan ongkir dari CSV jika tersedia
            $rawShipping = preg_replace(
                '/[^0-9]/',
                '',
                self::ambil($row, 'ongkir')
            );

            if ($rawShipping !== '') {
                $shipping = (int) $rawShipping;
            } elseif ($weight !== null && $zone !== null) {
                $zoneTariff = TarifZona::where(
                    'zona',
                    $zone
                )->first();

                if ($zoneTariff) {
                    $tariff = $zoneTariff->tarif_per_kg;

                    $calc = HitungTarif::hitung(
                        $weight,
                        0,
                        0,
                        0,
                        $tariff,
                        $service,
                        0,
                        0
                    );

                    $shipping = $calc['ongkir'];
                    $charged = $calc['berat_tertagih'];
                }
            }

            // Mencari kurir
            $courier = Kurir::where(
                'kode',
                strtoupper(self::ambil($row, 'kurir'))
            )->first();

            // Mencari pengirim
            $sender = Pelanggan::where(
                'nama',
                Str::title(self::ambil($row, 'pengirim'))
            )->first();

            // Membuat atau memperbarui paket
            $package = Paket::firstOrNew([
                'no_resi' => $resi
            ]);

            $isNew = !$package->exists;

            $package->fill([
                'no_resi' => $resi,
                'tanggal_masuk' => $date,
                'pelanggan_id' => $sender?->id,
                'nama_penerima' => Str::title($recipient),
                'telepon_penerima' => $recipientPhone,
                'kota_tujuan' => $city,
                'zona' => $zone,
                'berat_aktual' => $weight,
                'berat_tertagih' => $charged,
                'perlu_verifikasi' => $weight === null,
                'layanan' => $service,
                'tarif_per_kg_saat_input' => $tariff,
                'ongkir' => $shipping,
                'cod' => $cod,
                'nilai_cod' => $cod ? $codValue : 0,
                'biaya_cod' => $codFee,
                'status' => $status,
                'kurir_id' => $courier?->id,
                'diimpor' => true,
                'terkirim_pada' => $status === 'terkirim'
                    ? $date
                    : null,
                'disetor_pada' => (
                    $status === 'terkirim' && $cod
                )
                    ? $date
                    : null,
            ]);

            $package->save();

            // Membuat riwayat untuk paket baru
            if ($isNew) {
                PaketRiwayat::create([
                    'paket_id' => $package->id,
                    'waktu' => now(),
                    'status_lama' => null,
                    'status_baru' => $status,
                    'pelaku_id' => null,
                    'pelaku_peran' => 'Admin',
                    'catatan' => 'Data awal (diimpor)',
                ]);
            }

            $s['diimpor']++;
        }

        return $s;
    }
}