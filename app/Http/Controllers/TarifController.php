<?php

namespace App\Http\Controllers;

use App\Models\TarifZona;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function tampil()
    {
        return view('tarif', [
            'tarif'     => TarifZona::orderBy('zona')->get(),
            'bolehUbah' => auth()->user()->user == 'Manager',
        ]);
    }

    public function simpan(Request $request)
    {
        $tarif = TarifZona::where('zona', $request->zona)->first();
        if ($tarif == null) {
            return back()->with('error', 'Pilih zona terlebih dahulu.');
        }

        $nilai = $request->tarif_per_kg;
        if (!ctype_digit((string) $nilai) || (int) $nilai < 1) {
            return back()->with('error', 'Tarif harus berupa angka bulat lebih dari 0.');
        }
        if ((int) $nilai > 10000000) {
            return back()->with('error', 'Tarif terlalu besar.');
        }

        $tarif->tarif_per_kg = (int) $nilai;
        $tarif->diubah_oleh = auth()->user()->id;
        $tarif->save();

        return back()->with('sukses', 'Tarif zona' . $tarif->zona . ' diperbarui. Berlaku untuk paket baru.');
    }
}
