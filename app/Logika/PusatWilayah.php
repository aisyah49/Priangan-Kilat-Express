<?php

namespace App\Logika;

use Illuminate\Support\Facades\Http;

class PusatWilayah
{
    private static $ingat = [];
    private static $mati = false;

    // Mengembalikan status ditemukan, di_luar_zona, atau layanan_error.
    public static function cek($kota)
    {
        $kunci = strtolower(trim((string) $kota));
        if ($kunci === '') {
            return ['status' => 'di_luar_zona'];
        }

        if (isset(self::$ingat[$kunci])) {
            return ['status' => 'ditemukan', 'zona' => self::$ingat[$kunci]];
        }
        if (self::$mati) {
            return ['status' => 'layanan_error'];
        }

        try {
            $respon = Http::timeout(3)
                ->withHeaders(['X-API-Key' => config('services.pusat_wilayah.key')])
                ->get(config('services.pusat_wilayah.url'), ['kota' => $kota]);

            if ($respon->failed()) {
                self::$mati = true;
                return ['status' => 'layanan_error'];
            }

            $zona = $respon->json('zona');
            if (in_array($zona, [1, 2, 3, '1', '2', '3'], true)) {
                self::$ingat[$kunci] = (int) $zona;
                return ['status' => 'ditemukan', 'zona' => (int) $zona];
            }

            return ['status' => 'di_luar_zona'];
        } catch (\Throwable $e) {
            self::$mati = true;
            return ['status' => 'layanan_error'];
        }
    }

    // Dipakai proses impor: hasil angka zona atau null.
    public static function cariZona($kota)
    {
        $hasil = self::cek($kota);
        return $hasil['status'] === 'ditemukan' ? $hasil['zona'] : null;
    }
}
