<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Logika\UbahStatus;
use App\Models\Kurir;
use App\Models\Paket;
use Illuminate\Http\Request;

class PaketKurirController extends Controller
{
    // Mencari profil kurir dari akun yang login. Akun nonaktif dianggap tidak ada.
    private function kurirSaya(Request $request)
    {
        $user = $request->user();

        if (!$user->aktif) {
            return null;
        }

        return Kurir::where('user_id', $user->id)->first();
    }

    private function tolakAkses()
    {
        return response()->json(['pesan' => 'Akun kurir tidak aktif atau tidak ditemukan.'], 403);
    }

    private function bentuk($p)
    {
        return [
            'id'                 => $p->id,
            'no_resi'            => $p->no_resi,
            'nama_penerima'      => $p->nama_penerima,
            'telepon_penerima'   => $p->telepon_penerima,
            'alamat_penerima'    => $p->alamat_penerima,
            'kota_tujuan'        => $p->kota_tujuan,
            'layanan'            => $p->layanan,
            'berat_tertagih'     => $p->berat_tertagih,
            'cod'                => (bool) $p->cod,
            'nilai_cod'          => (int) $p->nilai_cod,
            'status'             => $p->status,
            'status_nama'        => Paket::STATUS[$p->status],
            'jumlah_gagal_kirim' => (int) $p->jumlah_gagal_kirim,
            'terkirim_pada'      => $p->terkirim_pada ? $p->terkirim_pada->format('d-m-Y H:i') : null,
            'sudah_disetor'      => $p->disetor_pada != null,
        ];
    }

    public function daftar(Request $request)
    {
        $kurir = $this->kurirSaya($request);

        if ($kurir == null) {
            return $this->tolakAkses();
        }

        $paket = Paket::where('kurir_id', $kurir->id)
            ->where('status', 'dikirim')
            ->orderBy('id')
            ->get();

        $hasil = [];
        foreach ($paket as $p) {
            $hasil[] = $this->bentuk($p);
        }

        return response()->json(['paket' => $hasil]);
    }

    // Paket kurir lain tidak bisa dibuka (dijawab "tidak ditemukan")
    public function detail(Request $request, $id)
    {
        $kurir = $this->kurirSaya($request);

        if ($kurir == null) {
            return $this->tolakAkses();
        }

        $paket = Paket::where('id', $id)->where('kurir_id', $kurir->id)->first();

        if ($paket == null) {
            return response()->json(['pesan' => 'Paket tidak ditemukan.'], 404);
        }

        return response()->json(['paket' => $this->bentuk($paket)]);
    }

    public function ubahStatus(Request $request, $id)
    {
        $kurir = $this->kurirSaya($request);

        if ($kurir == null) {
            return $this->tolakAkses();
        }

        $paket = Paket::where('id', $id)->where('kurir_id', $kurir->id)->first();

        if ($paket == null) {
            return response()->json(['pesan' => 'Paket tidak ditemukan.'], 404);
        }

        $tujuan = (string) $request->status;

        if ($tujuan != 'terkirim' && $tujuan != 'gagal_kirim') {
            return response()->json(['pesan' => 'Status hanya boleh Terkirim atau Gagal Kirim.'], 422);
        }

        $error = UbahStatus::ubah($paket->id, $tujuan, $request->user(), trim((string) $request->catatan));

        if ($error != null) {
            return response()->json(['pesan' => $error], 422);
        }

        return response()->json(['pesan' => 'Status berhasil diubah menjadi ' . Paket::STATUS[$tujuan] . '.']);
    }

    public function cod(Request $request)
    {
        $kurir = $this->kurirSaya($request);

        if ($kurir == null) {
            return $this->tolakAkses();
        }

        $paket = Paket::where('kurir_id', $kurir->id)
            ->where('cod', true)
            ->where('status', 'terkirim')
            ->orderBy('terkirim_pada', 'desc')
            ->get();

        $belum = 0;
        $sudah = 0;
        $hasil = [];

        foreach ($paket as $p) {
            if ($p->disetor_pada == null) {
                $belum = $belum + (int) $p->nilai_cod;
            } else {
                $sudah = $sudah + (int) $p->nilai_cod;
            }

            $hasil[] = $this->bentuk($p);
        }

        return response()->json([
            'total_belum_disetor' => $belum,
            'total_sudah_disetor' => $sudah,
            'paket'               => $hasil,
        ]);
    }
}