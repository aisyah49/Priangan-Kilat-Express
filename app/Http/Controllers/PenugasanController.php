<?php

namespace App\Http\Controllers;

use App\Logika\UbahStatus;
use App\Models\Kurir;
use App\Models\Paket;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    public function tampil(Request $request)
    {
        $query = Paket::whereIn('status', ['transit', 'gagal_kirim'])->orderBy('id');
        if ($request->kota != '') {
            $query->where('kota_tujan', $request->kota);
        }

        return view('penugasan', [
            'paket'      => $query->get(),
            'kurir'      => Kurir::with('user')->orderBy('kode')->get(),
            'daftarKota' => Paket::whereIn('status', ['transit', 'gagal_kirim'])->distinct()->pluck('kota_tujuan'),
        ]);
    }

    public function simpan(Request $request) 
    {
        $ids = $request->paket_id;
        if (!is_array($ids) || count($ids) == 0) {
            return back()->with('error', 'Pilih minimal satu paket.');
        }

        $error = UbahStatus::tugaskan($ids, $request->kurir_id, auth()->user());
        if ($error != null) {
            return back()->with('error', $error);
        }
        return back()->with('sukses', count($ids) . ' paket berhasil ditugaskan.');
    }
}
