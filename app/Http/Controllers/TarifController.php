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

        // modal per kg (untuk laporan keuntungan), boleh 0
        $modalBaru = $tarif->modal_per_kg;
        if ($request->has('modal_per_kg')) {
            $modal = preg_replace('/\D/', '', (string) $request->modal_per_kg);
            if ($modal === '') {
                return back()->with('error', 'Modal per kg harus berupa angka bulat (boleh 0).');
            }
            if ((int) $modal > 10000000) {
                return back()->with('error', 'Modal per kg terlalu besar.');
            }
            $modalBaru = (int) $modal;
        }

        if ($baru == $tarif->tarif_per_kg && $modalBaru == $tarif->modal_per_kg) {
            return back()->with('sukses', 'Tarif Zona ' . $tarif->zona . ' tidak berubah.');
        }

        $tarif->tarif_per_kg = $baru;
        $tarif->modal_per_kg = $modalBaru;
        $tarif->diubah_oleh  = auth()->user()->id;
        $tarif->save();

        return back()->with(
            'sukses',
            'Zona ' . $tarif->zona . ' disimpan: tarif Rp' . number_format($baru, 0, ',', '.') . '/kg, modal Rp' . number_format($modalBaru, 0, ',', '.') . '/kg. Tarif baru berlaku untuk paket baru.'
        );
    }
}
