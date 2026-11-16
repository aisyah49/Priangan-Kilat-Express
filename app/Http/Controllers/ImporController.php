<?php

namespace App\Http\Controllers;

use App\Logika\ImporData;
use Illuminate\Http\Request;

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
            'kurir' => 'required|file|mimes:csv,txt|max:10240',
            'pelanggan' => 'required|file|mimes:csv,txt|max:10240',
            'paket' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $hasil = [
            [
                'Kurir',
                ImporData::imporKurir(
                    ImporData::baca(
                        $request->file('kurir')->getRealPath()
                    )
                )
            ],
            [
                'Pelanggan',
                ImporData::imporPelanggan(
                    ImporData::baca(
                        $request->file('pelanggan')->getRealPath()
                    )
                )
            ],
            [
                'Paket',
                ImporData::imporPaket(
                    ImporData::baca(
                        $request->file('paket')->getRealPath()
                    )
                )
            ],
        ];

        return back()
            ->with('hasil', $hasil)
            ->with('sukses', 'Impor selesai.');
    }
}