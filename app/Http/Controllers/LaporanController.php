<?php

namespace App\Http\Controllers;

use App\Logika\Laporan;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\TarifZona;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Tab 1: Pengiriman dan Pendapatan (ada filter tanggal)
    public function laporan(Request $request)
    {
        $dari   = trim((string) $request->dari);
        $sampai = trim((string) $request->sampai);
        if ($dari == '') {
            $dari = now()->startOfMonth()->toDateString();
        }
        if ($sampai == '') {
            $sampai = now()->toDateString();
        }

        if (strtotime($dari) === false || strtotime($sampai) === false) {
            return redirect('/manajer/laporan')->with('error', 'Format tanggal tidak valid.');
        }
        if ($dari > $sampai) {
            return redirect('/manajer/laporan')->with('error', 'Tanggal "dari" tidak boleh lebih besar dari "sampai".');
        }

        return view('laporan', [
            'dari'       => $dari,
            'sampai'     => $sampai,
            'pengiriman' => Laporan::pengiriman($dari, $sampai),
            'pendapatan' => Laporan::pendapatanPerZona($dari, $sampai),
            'tarifZona'  => TarifZona::orderBy('zona')->get(),
        ]);
    }

    // Tab 2: Rekap COD (semua paket COD Terkirim, tanpa batas periode)
    public function cod(Request $request)
    {
        $kurirId = trim((string) $request->kurir_id);
        $setor   = trim((string) $request->setor);

        $query = Paket::with('kurir')
            ->where('cod', true)
            ->where('status', 'terkirim');

        if ($kurirId != '') {
            $query->where('kurir_id', $kurirId);
        }
        if ($setor == 'belum') {
            $query->whereNull('disetor_pada');
        }
        if ($setor == 'sudah') {
            $query->whereNotNull('disetor_pada');
        }

        return view('laporan-cod', [
            'rekap'       => Laporan::rekapCodSemuaKurir(),
            'daftarKurir' => Kurir::with('user')->orderBy('kode')->get(),
            'paketCod'    => $query->orderBy('terkirim_pada', 'desc')->get(),
            'kurirId'     => $kurirId,
            'setor'       => $setor,
        ]);
    }

    // Tab 3: Performa Kurir
    public function performa()
    {
        return view('performa', ['baris' => Laporan::performaKurir()]);
    }
}
