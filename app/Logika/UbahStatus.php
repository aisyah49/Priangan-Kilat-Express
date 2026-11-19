<?php

namespace App\Logika;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use Illuminate\Support\Facades\DB;

class UbahStatus
{
    const PERAN_TUJUAN = [
        'transit'     => 'Admin',
        'dikirim'     => 'Admin',
        'retur'       => 'Admin',
        'terkirim'    => 'kurir',
        'gagal_kirim' => 'kurir',
    ];

    public static function ubah($paketId, $tujuan, $pelaku, $catatan = null)
    {
        DB::beginTransaction();

        $paket = Paket::where('id', $paketId)->lockForUpdate()->first();

        if ($paket == null) {
            return self::tolak('Paket tidak ditemukan.');
        }

        if (!isset(Paket::STATUS[$tujuan])) {
            return self::tolak('Status tujuan tidak dikenal.');
        }

        $asal = $paket->status;
        $namaAsal = Paket::STATUS[$asal];
        $namaTujuan = Paket::STATUS[$tujuan];

        if (count(Paket::STATUS_BERIKUTNYA[$asal]) == 0) {
            return self::tolak('Status ' . $namaAsal . ' bersifat final dan tidak dapat diubah.');
        }

        if (!in_array($tujuan, Paket::STATUS_BERIKUTNYA[$asal])) {
            return self::tolak('Perubahan ' . $namaAsal . ' → ' . $namaTujuan . ' tidak diperbolehkan: status tidak boleh loncat.');
        }

        if ($tujuan == 'dikirim') {
            return self::tolak('Penugasan ke kurir dilakukan lewat menu Penugasan Kurir.');
        }

        if (self::PERAN_TUJUAN[$tujuan] != $pelaku->user) {
            return self::tolak('Status ' . $namaTujuan . ' hanya dapat ditetapkan oleh ' . self::PERAN_TUJUAN[$tujuan] . '.');
        }

        if ($tujuan == 'retur' && !$paket->bolehRetur()) {
            return self::tolak('Retur hanya boleh setelah paket gagal dikirim 2 kali.');
        }

        if ($pelaku->user == 'kurir') {
            $kurir = Kurir::where('user_id', $pelaku->id)->first();

            if ($kurir == null || $paket->kurir_id != $kurir->id) {
                return self::tolak('Paket ini bukan milik Anda.');
            }
        }

        if ($tujuan == 'gagal_kirim' && trim((string) $catatan) == '') {
            return self::tolak('Catatan wajib diisi untuk Gagal Kirim.');
        }

        self::terapkan($paket, $tujuan, $pelaku, $catatan);

        DB::commit();

        return null;
    }

    public static function terapkan($paket, $tujuan, $pelaku, $catatan, $kurirId = null)
    {
        $asal = $paket->status;

        $paket->status = $tujuan;

        if ($tujuan == 'gagal_kirim') {
            $paket->jumlah_gagal_kirim = $paket->jumlah_gagal_kirim + 1;
        }

        if ($tujuan == 'terkirim') {
            $paket->terkirim_pada = now();
        }

        if ($kurirId != null) {
            $paket->kurir_id = $kurirId;
        }

        $paket->save();

        PaketRiwayat::create([
            'paket_id' => $paket->id,
            'waktu' => now(),
            'status_lama' => $asal,
            'status_baru' => $tujuan,
            'pelaku_id' => $pelaku->id,
            'pelaku_peran' => $pelaku->user == 'kurir' ? 'Kurir' : 'Admin',
            'catatan' => $catatan,
        ]);
    }

    public static function tugaskan($ids, $kurirId, $pelaku)
    {
        $pesanTolak = 'Penugasan ditolak: kurir nonaktif atau jumlah paket Dikirim melebihi 20.';

        DB::beginTransaction();

        $kurir = Kurir::with('user')->where('id', $kurirId)->lockForUpdate()->first();

        if ($kurir == null) {
            return self::tolak('Pilih kurir terlebih dahulu.');
        }

        if (!$kurir->user->aktif) {
            return self::tolak($pesanTolak);
        }

        $ids = array_values(array_unique($ids));
        $daftarPaket = Paket::whereIn('id', $ids)->lockForUpdate()->get();

        if ($daftarPaket->count() != count($ids)) {
            return self::tolak('Ada paket yang tidak ditemukan.');
        }

        foreach ($daftarPaket as $paket) {
            if (!in_array('dikirim', Paket::STATUS_BERIKUTNYA[$paket->status])) {
                return self::tolak('Paket ' . $paket->no_resi . ' tidak bisa ditugaskan dari status ' . Paket::STATUS[$paket->status] . '.');
            }

            if ($paket->status == 'gagal_kirim' && $paket->jumlah_gagal_kirim >= 2) {
                return self::tolak('Paket ' . $paket->no_resi . ' sudah gagal dikirim 2 kali dan hanya bisa diretur.');
            }
        }

        if ($kurir->jumlahDikirim() + $daftarPaket->count() > $kurir->batas_paket) {
            return self::tolak($pesanTolak);
        }

        foreach ($daftarPaket as $paket) {
            self::terapkan($paket, 'dikirim', $pelaku, 'Ditugaskan ke kurir ' . $kurir->kode, $kurir->id);
        }

        DB::commit();

        return null;
    }

    private static function tolak($pesan)
    {
        DB::rollBack();

        return $pesan;
    }
}