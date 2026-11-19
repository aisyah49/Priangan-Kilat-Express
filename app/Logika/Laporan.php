<?php

namespace App\Logika;

use App\Models\Paket;
use Illuminate\Support\Facades\DB;

class Laporan
{
    public static function pengiriman($dari, $sampai)
    {
        $hitung = Paket::whereBetween('tanggal_masuk', [$dari, $sampai])
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $baris = [];
        $total = 0;
        foreach (Paket::STATUS as $kode => $nama) {
            $jumlah = $hitung[$kode] ?? 0;      
            $baris[] = ['nama' => $nama, 'jumlah' => $jumlah];
            $total = $total + $jumlah;
        }

        return ['baris' => $baris, 'total' => $total];
    }

    public static function pendapatanPerZona($dari, $sampai)
    {
        $data = Paket::whereBetween('tanggal_masuk', [$dari, $sampai])
            ->select(
                'zona',
                DB::raw('COALESCE(SUM(ongkir),0) as ongkir'),
                DB::raw('COALESCE(SUM(biaya_cod),0) as biaya_cod'),
                DB::raw('COALESCE(SUM(biaya_asuransi),0) as biaya_asuransi')
            )
            ->groupBy('zona')
            ->orderBy('zona')
            ->get();

        $baris = [];
        $total = ['ongkir' => 0, 'biaya_cod' => 0, 'biaya_asuransi' => 0, 'total' => 0];

        foreach ($data as $d) {
            $jumlah = $d->ongkir + $d->biaya_cod + $d->biaya_asuransi;
            $baris[] = [
                'zona' => $d->zona == null ? 'Tanpa zona' : 'Zona ' . $d->zona,
                'ongkir' => $d->ongkir,
                'biaya_cod' => $d->biaya_cod,
                'biaya_asuransi' => $d->biaya_asuransi,
                'total' => $jumlah,
            ];
            $total['ongkir'] += $d->ongkir;
            $total['biaya_cod'] += $d->biaya_cod;
            $total['biaya_asuransi'] += $d->biaya_asuransi;
            $total['total'] += $jumlah;
        }

        return ['baris' => $baris, 'total' => $total];
    }

    public static function rekapCodPerKurir()
    {
        return Paket::join('kurir', 'kurir.id', '=', 'paket.kurir_id')
            ->where('paket.cod', true)
            ->where('paket.status', 'terkirim')
            ->select(
                'kurir.kode',
                DB::raw('SUM(CASE WHEN paket.disetor_pada IS NULL THEN paket.nilai_cod ELSE 0 END) as belum_disetor'),
                DB::raw('SUM(CASE WHEN paket.disetor_pada IS NOT NULL THEN paket.nilai_cod ELSE 0 END) as sudah_disetor')
            )
            ->groupBy('kurir.id', 'kurir.kode')
            ->orderBy('kurir.kode')
            ->get();
    }

    public static function performaKurir()
    {
        $data = DB::table('paket_riwayat')
            ->join('kurir', 'kurir.user_id', '=', 'paket_riwayat.pelaku_id')
            ->where('paket_riwayat.pelaku_peran', 'Kurir')
            ->whereIn('paket_riwayat.status_baru', ['terkirim', 'gagal_kirim'])
            ->select(
                'kurir.kode',
                DB::raw("SUM(paket_riwayat.status_baru = 'terkirim') as terkirim"),
                DB::raw("SUM(paket_riwayat.status_baru = 'gagal_kirim') as gagal")
            )
            ->groupBy('kurir.id', 'kurir.kode')
            ->orderBy('kurir.kode')
            ->get();

        $baris = [];
        foreach ($data as $d) {
            $jumlah = $d->terkirim + $d->gagal;
            $persenTerkirim = $jumlah > 0 ? round($d->terkirim / $jumlah * 100) : 0;
            $baris[] = [
                'kode' => $d->kode,
                'terkirim' => $d->terkirim,
                'gagal' => $d->gagal,
                'persen_terkirim' => $persenTerkirim,
                'persen_gagal' => $jumlah > 0 ? 100 - $persenTerkirim : 0,
            ];
        }
        return $baris;
    }
}