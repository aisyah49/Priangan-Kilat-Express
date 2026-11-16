
<?php

namespace App\Logika;

use Illuminate\Support\Facades\Http;

class PusatWilayah
{
    private static $ingat = [];
    private static $mati = false;

    public static function cariZona($kota)
    {
        $kunci = strtolower(trim($kota));

        if ($kunci == '') {
            return null;
        }

        if (isset(self::$ingat[$kunci])) {
            return self::$ingat[$kunci];
        }

        if (self::$mati) {
            return null;
        }

        try {
            $respon = Http::timeout(3)
                ->withHeaders([
                    'X-API-Key' => config('services.pusat_wilayah.key'),
                ])
                ->get(config('services.pusat_wilayah.url'), [
                    'kota' => $kota,
                ]);

            if ($respon->failed()) {
                self::$mati = true;
                return null;
            }

            $zona = $respon->json('zona');

            if (in_array($zona, [1, 2, 3, '1', '2', '3'], true)) {
                self::$ingat[$kunci] = (int) $zona;

                return (int) $zona;
            }

            return null;

        } catch (\Throwable $e) {
            self::$mati = true;

            return null;
        }
    }
}
