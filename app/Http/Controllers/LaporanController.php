<?php

namespace App\Http\Controllers;

use App\Logika\Laporan;
use App\Models\Kurir;
use App\Models\Paket;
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
            return redirect('/manajer/laporan')->with('error', 'Format tanggal tidak valid.');
        }
        if ($dari > $sampai) {
            return redirect('/manajer/laporan')->with('error', 'Tanggal "dari" tidak boleh lebih besar dari "sampai".');
        }
        $codDari   = trim((string) $request->cod_dari);
        $codSampai = trim((string) $request->cod_sampai);
        $kurirId   = trim((string) $request->kurir_id);
        $setor     = trim((string) $request->setor);

        if (($codDari != '' && strtotime($codDari) === false) || ($codSampai != '' && strtotime($codSampai) === false)) {
            return redirect('/manajer/laporan')->with('error', 'Format tanggal rekap COD tidak valid.');
        }
        if ($codDari != '' && $codSampai != '' && $codDari > $codSampai) {
            return redirect('/manajer/laporan')->with('error', 'Tanggal "dari" rekap COD tidak boleh lebih besar dari "sampai".');
        }

        $query = Paket::with('kurir.user')
            ->where('cod', true)
            ->where('status', 'terkirim');

        if ($codDari != '') {
            $query->whereDate('terkirim_pada', '>=', $codDari);
        }
        if ($codSampai != '') {
            $query->whereDate('terkirim_pada', '<=', $codSampai);
        }
        if ($kurirId != '') {
            $query->where('kurir_id', $kurirId);
        }
        if ($setor == 'belum') {
            $query->whereNull('disetor_pada');
        }
        if ($setor == 'sudah') {
            $query->whereNotNull('disetor_pada');
        }

        $paketCod = $query->orderBy('terkirim_pada', 'desc')->get();

        $perKurir = [];
        $totalCod = ['jumlah' => 0, 'belum' => 0, 'sudah' => 0];

        foreach ($paketCod as $p) {
            $kode = $p->kurir->kode ?? '-';

            if (!isset($perKurir[$kode])) {
                $perKurir[$kode] = [
                    'kode'   => $kode,
                    'nama'   => $p->kurir->user->nama ?? '-',
                    'jumlah' => 0,
                    'belum'  => 0,
                    'sudah'  => 0,
                ];
            }

            $perKurir[$kode]['jumlah']++;
            $totalCod['jumlah']++;

            if ($p->sudahDisetor()) {
                $perKurir[$kode]['sudah'] += $p->nilai_cod;
                $totalCod['sudah'] += $p->nilai_cod;
            } else {
                $perKurir[$kode]['belum'] += $p->nilai_cod;
                $totalCod['belum'] += $p->nilai_cod;
            }
        }

        ksort($perKurir);

        return view('laporan', [
            'dari'        => $dari,
            'sampai'      => $sampai,
            'pengiriman'  => Laporan::pengiriman($dari, $sampai),
            'pendapatan'  => Laporan::pendapatanPerZona($dari, $sampai),
            'codDari'     => $codDari,
            'codSampai'   => $codSampai,
            'kurirId'     => $kurirId,
            'setor'       => $setor,
            'daftarKurir' => Kurir::with('user')->orderBy('kode')->get(),
            'paketCod'    => $paketCod,
            'perKurir'    => $perKurir,
            'totalCod'    => $totalCod,
        ]);
    }

    public function performa()
    {
        return view('performa', ['baris' => Laporan::performaKurir()]);
    }
}
