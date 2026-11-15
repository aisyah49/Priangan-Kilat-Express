<?php

namespace App\Http\Controllers;

use App\Logika\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function laporan(Request $request)
    {
        $dari   = $request->dari;
        $sampai = $request->sampai;
        if ($dari == '') {
            $dari = now()->startOfMonth()->toDateString();
        }
        if ($sampai == '') {
            $sampai = now()->toDateString();
        }

        if (strtotime($dari) === false || strtotime($sampai) === false) {
            return back()->with('error', 'Format tanggal tidak valid.');
        }
        if ($dari > $sampai) {
            return back()->with('error', 'Tanggal "dari" tidak boleh lebih besar dari "sampai".');
        }

        return view('laporan', [
            'dari'   => $dari,
            'sampai' => $sampai,
            'pengiriman' => Laporan::pengiriman($dari, $sampai),
            'pendapatan' => Laporan::pendapatanPerZona($dari, $sampai),
            'rekapCod' => Laporan::rekapCodPerKurir(),
        ]);
    }

    public function performa()
    {
        return view('performa', ['baris' => Laporan::performaKurir()]);
    }
}
