<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class SetoranCodController extends Controller
{
    public function tampil()
    {
        $paket = Paket::with('kurir')
            ->where('cod', true)
            ->where('status', 'terkirim')
            ->orderBy('terkirim_pada')
            ->get();

        return view('setoran-cod', ['paket' => $paket]);
    }

    public function simpan(Request $request)
    {
        $ids = $request->paket_id;
        if (!is_array($ids) || count($ids) == 0) {
            return back()->with('error', 'Pilih minimal satu paket.');
        }

        $berhasil = 0;
        $gagal = 0;

        foreach ($ids as $id) {
            $jumlah = Paket::where('id', $id)
                ->where('cod', true)
                ->where('status', 'terkirim')
                ->whereNull('disetor_pada')
                ->update([
                    'disetor_pada' => now(),
                    'disetor_oleh' => auth()->user()->id,
                ]);

            if ($jumlah == 1) {
                $berhasil++;
            } else {
                $gagal++;
            }
        }

        if ($gagal > 0) {
            return back()->with('error', $berhasil . ' paket dicatat. ' . $gagal
                . ' ditolak: setoran hanya untuk paket COD Terkirim yang belum disetor.');
        }
        return back()->with('sukses', $berhasil . ' setoran COD dicatat.');
    }
}
