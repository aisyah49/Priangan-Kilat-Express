
<?php

namespace App\Http\Controllers;

use App\Logika\ImporData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ImporController extends Controller
{
    public function tampil()
    {
        return view('impor', [
            'hasil' => session('hasil')
        ]);
    }

    public function proses(Request $request)
    {
        $request->validate([
            'kurir' => 'nullable|file|mimes:csv,txt|max:10240',
            'pelanggan' => 'nullable|file|mimes:csv,txt|max:10240',
            'zona' => 'nullable|file|mimes:csv,txt|max:10240',
            'paket_histori' => 'nullable|file|mimes:csv,txt|max:10240',
            'paket_dikirim' => 'nullable|file|mimes:csv,txt|max:10240',
        ]);

        $jenisFile = [
            'kurir' => 'Kurir',
            'pelanggan' => 'Pelanggan',
            'zona' => 'Zona',
            'paket_histori' => 'Paket Histori',
            'paket_dikirim' => 'Paket Dikirim',
        ];

        $fungsiImpor = [
            'kurir' => 'imporKurir',
            'pelanggan' => 'imporPelanggan',
            'zona' => 'imporZona',
            'paket_histori' => 'imporPaket',
            'paket_dikirim' => 'imporPaketDikirim',
        ];

        $adaFile = false;
        $hasil = [];

        foreach ($jenisFile as $field => $nama) {
            if ($request->hasFile($field)) {
                $adaFile = true;
            }
        }

        if (!$adaFile) {
            throw ValidationException::withMessages([
                'kurir' => 'Pilih minimal satu file CSV untuk diimpor.'
            ]);
        }

        DB::transaction(function () use (
            $request,
            $jenisFile,
            $fungsiImpor,
            &$hasil
        ) {
            foreach ($jenisFile as $field => $nama) {
                if (!$request->hasFile($field)) {
                    continue;
                }

                $fungsi = $fungsiImpor[$field];

                if (!method_exists(ImporData::class, $fungsi)) {
                    throw new \RuntimeException(
                        "Fungsi {$fungsi} belum tersedia di ImporData.php."
                    );
                }

                $read = ImporData::baca(
                    $request->file($field)->getRealPath()
                );

                $hasil[] = [
                    $nama,
                    ImporData::$fungsi($read)
                ];
            }
        });

        return back()
            ->with('hasil', $hasil)
            ->with('sukses', 'Proses impor selesai.');
    }
}
