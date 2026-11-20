<?php

namespace App\Models;

use App\Logika\Telepon;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table   = 'paket';
    protected $guarded = [];

    const STATUS = [
        'diterima'    => 'Diterima',
        'transit'     => 'Transit',
        'dikirim'     => 'Dikirim',
        'terkirim'    => 'Terkirim',
        'gagal_kirim' => 'Gagal Kirim',
        'retur'       => 'Retur',
    ];

    const STATUS_BERIKUTNYA = [
        'diterima'    => ['transit'],
        'transit'     => ['dikirim'],
        'dikirim'     => ['terkirim', 'gagal_kirim'],
        'gagal_kirim' => ['dikirim', 'retur'],
        'terkirim'    => [],
        'retur'       => []
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk'    => 'date',
            'terkirim_pada'    => 'datetime',
            'disetor_pada'     => 'datetime',
            'cod'              => 'boolean',
            'zona_manual'      => 'boolean',
            'perlu_verifikasi' => 'boolean',
            'diimpor'          => 'boolean',
        ];
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kurir()
    {
        return $this->belongsTo(Kurir::class);
    }

    public function riwayat()
    {
        return $this->hasMany(PaketRiwayat::class)->orderBy('waktu')->orderBy('id');
    }

    public function status()
    {
        return self::STATUS[$this->status];
    }

    public function sudahDisetor()
    {
        return $this->disetor_pada != null;
    }

    public function bolehKirimUlang()
    {
        return $this->status == 'gagal_kirim' && $this->jumlah_gagal_kirim < 2;
    }

    public function bolehRetur()
    {
        return $this->status == 'gagal_kirim' && $this->jumlah_gagal_kirim >= 2;
    }

    public function totalBayar()
    {
        return (int) $this->ongkir + (int) $this->biaya_cod + (int) $this->biaya_asuransi;
    }

    public function teleponSamar()
    {
        return Telepon::samarkan($this->telepon_penerima);
    }

    public function masukTransit()
    {
        $waktu = PaketRiwayat::where('paket_id', $this->id)->where('status_baru', 'transit')->max('waktu');
        if ($waktu == null) {
            return $this->tanggal_masuk;
        }
        return \Carbon\Carbon::parse($waktu);
    }

    // Tertahan = masih Transit (belum ditugaskan ke kurir) lebih dari 3 hari
    public function tertahan()
    {
        if ($this->status != 'transit') {
            return false;
        }
        return $this->masukTransit()->lt(now()->subDays(3));
    }

    // Sudah berapa hari paket tertahan (dihitung dari waktu sekarang). 0 bila tidak tertahan.
    public function hariTertahan()
    {
        if (!$this->tertahan()) {
            return 0;
        }
        return (int) floor(now()->diffInDays($this->masukTransit(), true));
    }
}
