<?php

namespace App\Logika;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\TarifZona;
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

    // Pendapatan dan keuntungan per zona.
    // keuntungan = pendapatan (ongkir + biaya COD + asuransi) - biaya kirim (berat ditagih x modal per kg zona)
    public static function pendapatanPerZona($dari, $sampai)
    {
        $data = Paket::whereBetween('tanggal_masuk', [$dari, $sampai])
            ->select(
                'zona',
                DB::raw('COUNT(*) as jumlah'),
                DB::raw('COALESCE(SUM(berat_tertagih),0) as berat'),
                DB::raw('COALESCE(SUM(ongkir),0) as ongkir'),
                DB::raw('COALESCE(SUM(biaya_cod),0) as biaya_cod'),
                DB::raw('COALESCE(SUM(biaya_asuransi),0) as biaya_asuransi')
            )
            ->groupBy('zona')
            ->orderBy('zona')
            ->get();

        $modal = TarifZona::pluck('modal_per_kg', 'zona');

        $baris = [];
        $total = [
            'jumlah' => 0, 'berat' => 0, 'ongkir' => 0, 'biaya_cod' => 0,
            'biaya_asuransi' => 0, 'total' => 0, 'biaya_kirim' => 0, 'untung' => 0, 'margin' => 0,
        ];

        foreach ($data as $d) {
            $jumlah = $d->ongkir + $d->biaya_cod + $d->biaya_asuransi;
            $biayaKirim = (int) round($d->berat * ($modal[$d->zona] ?? 0));
            $untung = $jumlah - $biayaKirim;

            $baris[] = [
                'zona' => $d->zona == null ? 'Tanpa zona' : 'Zona ' . $d->zona,
                'jumlah' => $d->jumlah,
                'berat' => $d->berat,
                'ongkir' => $d->ongkir,
                'biaya_cod' => $d->biaya_cod,
                'biaya_asuransi' => $d->biaya_asuransi,
                'total' => $jumlah,
                'biaya_kirim' => $biayaKirim,
                'untung' => $untung,
                'margin' => $jumlah > 0 ? round($untung / $jumlah * 100, 1) : 0,
            ];
            $total['jumlah'] += $d->jumlah;
            $total['berat'] += $d->berat;
            $total['ongkir'] += $d->ongkir;
            $total['biaya_cod'] += $d->biaya_cod;
            $total['biaya_asuransi'] += $d->biaya_asuransi;
            $total['total'] += $jumlah;
            $total['biaya_kirim'] += $biayaKirim;
            $total['untung'] += $untung;
        }
        $total['margin'] = $total['total'] > 0 ? round($total['untung'] / $total['total'] * 100, 1) : 0;

        return ['baris' => $baris, 'total' => $total];
    }

    // Rekap COD semua kurir (termasuk yang belum punya COD): paket COD berstatus Terkirim
    public static function rekapCodSemuaKurir()
    {
        $jumlah = Paket::where('cod', true)
            ->where('status', 'terkirim')
            ->select(
                'kurir_id',
                DB::raw('SUM(CASE WHEN disetor_pada IS NULL THEN nilai_cod ELSE 0 END) as belum'),
                DB::raw('SUM(CASE WHEN disetor_pada IS NOT NULL THEN nilai_cod ELSE 0 END) as sudah')
            )
            ->groupBy('kurir_id')
            ->get()
            ->keyBy('kurir_id');

        $baris = [];
        $total = ['belum' => 0, 'sudah' => 0];

        foreach (Kurir::with('user')->orderBy('kode')->get() as $k) {
            $belum = (int) ($jumlah[$k->id]->belum ?? 0);
            $sudah = (int) ($jumlah[$k->id]->sudah ?? 0);
            $baris[] = [
                'kode'  => $k->kode,
                'nama'  => $k->user->nama ?? '-',
                'aktif' => (bool) ($k->user->aktif ?? false),
                'belum' => $belum,
                'sudah' => $sudah,
            ];
            $total['belum'] += $belum;
            $total['sudah'] += $sudah;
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