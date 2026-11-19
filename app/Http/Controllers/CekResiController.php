<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class CekResiController extends Controller
{
    public function tampil(Request $request)
    {
        $hasil  = null;
        $dicari = trim((string) $request->resi);

        if ($dicari != '') {
            $paket = Paket::where('no_resi', strtoupper($dicari))->first();

            if ($paket == null) {
                return response()->view('cek-resi', [
                    'hasil' => null, 
                    'tidakAda' => true, 
                    'dicari' => $dicari
                ], 404);
            }

            $riwayat = [];
            $daftar  = $paket->riwayat()->reorder()->orderBy('waktu', 'desc')->orderBy('id', 'desc')->get();
            foreach ($daftar as $r) {
                $riwayat[] = [
                    'waktu'   => $r->waktu->format('d-m-Y H:i'),
                    'status'  => Paket::STATUS[$r->status_baru],
                    'catatan' => $r->catatan,
                ];
            }

            $hasil = [
                'no_resi'  => $paket->no_resi,
                'telepon'  => $paket->teleponSamar(),
                'riwayat'  => $riwayat,
            ];
        }

        return view('cek-resi', ['hasil' => $hasil, 'tidakAda' => false, 'dicari' => $dicari]);
    }
}
