<?php

namespace App\Http\Controllers;

use App\Models\TarifZona;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function tampil()
    {
        return view('tarif', [
            'tarif'     => TarifZona::with('pengubah')->orderBy('zona')->get(),
            'bolehUbah' => auth()->user()->user == 'Manager',
        ]);
    }

    public function simpan(Request $request)
    {
        if (auth()->user()->user != 'Manager') {
            abort(403);
        }

        $tarif = TarifZona::where('zona', $request->zona)->first();
        if ($tarif == null) {
            return back()->with('error', 'Zona tidak ditemukan.');
        }

        $nilai = preg_replace('/\D/', '', (string) $request->tarif_per_kg);
        if ($nilai === '' || (int) $nilai < 1) {
            return back()->with('error', 'Tarif harus berupa angka bulat lebih dari 0.');
        }
        if ((int) $nilai > 10000000) {
            return back()->with('error', 'Tarif terlalu besar.');
        }

        $baru = (int) $nilai;

        if ($baru == $tarif->tarif_per_kg) {
            return back()->with('sukses', 'Tarif Zona ' . $tarif->zona . ' tidak berubah.');
        }

        $tarif->tarif_per_kg = $baru;
        $tarif->diubah_oleh  = auth()->user()->id;  
        $tarif->save();

        return back()->with(
            'sukses',
            'Tarif Zona ' . $tarif->zona . ' diubah menjadi Rp' . number_format($baru, 0, ',', '.') . '/kg. Berlaku untuk paket baru.'
        );
    }
}