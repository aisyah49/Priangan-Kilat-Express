<?php

namespace App\Http\Controllers;

use App\Logika\Laporan;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;

class DashboardController extends Controller
{
    public function tampil()
    {
        $awalBulan = now()->startOfMonth()->toDateString();
        $hariIni   = now()->toDateString();

        $tertahan = Paket::where('status', 'transit')->get()
            ->filter(fn ($p) => $p->tertahan())
            ->count();

        return view('dashboard', [
            'awalBulan'       => $awalBulan,
            'hariIni'         => $hariIni,
            'paketHariIni'    => Paket::whereDate('tanggal_masuk', $hariIni)->count(),
            'dalamPerjalanan' => Paket::whereIn('status', ['transit', 'dikirim'])->count(),
            'tertahan'        => $tertahan,
            'codBelumDisetor' => Paket::where('cod', true)
                ->where('status', 'terkirim')
                ->whereNull('disetor_pada')
                ->sum('nilai_cod'),
            'kurirAktif'      => Kurir::whereHas('user', fn ($q) => $q->where('aktif', true))->count(),
            'jumlahPelanggan' => Pelanggan::count(),
            'pengiriman'      => Laporan::pengiriman($awalBulan, $hariIni),
            'pendapatan'      => Laporan::pendapatanPerZona($awalBulan, $hariIni),
        ]);
    }
}
