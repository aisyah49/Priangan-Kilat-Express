<?php

namespace App\Http\Controllers;

use App\Logika\UbahStatus;
use App\Models\Kurir;
use App\Models\Paket;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    private function paketSiap()
    {
        return Paket::where(function ($q) {
            $q->where('status', 'transit')
              ->orWhere(function ($q2) {
                  $q2->where('status', 'gagal_kirim')->where('jumlah_gagal_kirim', '<', 2);
              });
        });
    }

    public function tampil(Request $request)
    {
        $query = $this->paketSiap()->orderBy('id');

        if ($request->kota != '') {
            $query->where('kota_tujuan', $request->kota);
        }

        $kurir = Kurir::with('user')->orderBy('kode')->get();
        foreach ($kurir as $k) {
            $k->dikirim = $k->jumlahDikirim();
            $k->batas   = $k->batas_paket ?: 20;
        }

        return view('penugasan', [
            'paket'      => $query->get(),
            'kurir'      => $kurir,
            'daftarKota' => $this->paketSiap()->distinct()->pluck('kota_tujuan'),
        ]);
    }

    public function simpan(Request $request)
    {
        $ids = $request->paket_id;

        if (!is_array($ids) || count($ids) == 0) {
            return back()->with('error', 'Pilih minimal satu paket.');
        }

        $kurir = Kurir::with('user')->find($request->kurir_id);
        if ($kurir == null) {
            return back()->with('error', 'Pilih kurir terlebih dahulu.');
        }
        if (!$kurir->user->aktif) {
            return back()->with('error', 'Kurir ' . $kurir->kode . ' nonaktif dan tidak bisa diberi tugas.');
        }

        $batas    = $kurir->batas_paket ?: 20;
        $sekarang = $kurir->jumlahDikirim();
        $sisa     = max(0, $batas - $sekarang);

        if ($sisa == 0) {
            return back()->with(
                'error',
                'Kurir ' . $kurir->kode . ' sudah maksimal (' . $sekarang . '/' . $batas . ' paket Dikirim). Pilih kurir lain.'
            );
        }
        if (count($ids) > $sisa) {
            return back()->with(
                'error',
                'Kurir ' . $kurir->kode . ' hanya bisa menerima ' . $sisa . ' paket lagi (' . $sekarang . '/' . $batas . '). Anda memilih ' . count($ids) . ' paket.'
            );
        }

        $error = UbahStatus::tugaskan($ids, $request->kurir_id, auth()->user());

        if ($error != null) {
            return back()->with('error', $error);
        }

        return back()->with(
            'sukses',
            count($ids) . ' paket berhasil ditugaskan ke ' . $kurir->kode . ' (' . ($sekarang + count($ids)) . '/' . $batas . ').'
        );
    }
}