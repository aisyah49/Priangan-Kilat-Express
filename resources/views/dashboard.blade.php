@extends('layout')
@section('judul', 'Dashboard')

@section('isi')
    <style>
        .dash-judul { margin: 6px 0 12px; font-size: 16px; color: var(--biru-tua); }
        .dash-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .dash-grid .stat { display: flex; flex-direction: column; min-height: 118px; }
        .dash-grid .stat small { margin-top: auto; }
        .dash-ket { font-weight: normal; font-size: 13px; color: var(--abu); }
        .dash-tabel { max-width: 520px; }
        .dash-tabel td:last-child, .dash-tabel th:last-child { text-align: right; width: 140px; }
        @media (max-width: 1100px) { .dash-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px)  { .dash-grid { grid-template-columns: 1fr; } }
    </style>

    <h2>Dashboard</h2>

    <h3 class="dash-judul">Pengiriman</h3>
    <div class="dash-grid">
        <div class="stat">
            <div class="label">Paket masuk hari ini</div>
            <div class="angka">{{ $paketHariIni }}</div>
            <small>{{ date('d M Y', strtotime($hariIni)) }}</small>
        </div>
        <div class="stat">
            <div class="label">Paket masuk bulan ini</div>
            <div class="angka">{{ $pengiriman['total'] }}</div>
            <small>Sejak {{ date('d M Y', strtotime($awalBulan)) }}</small>
        </div>
        <div class="stat">
            <div class="label">Sedang dalam perjalanan</div>
            <div class="angka">{{ $dalamPerjalanan }}</div>
            <small>Transit + Dikirim</small>
        </div>
        <div class="stat">
            <div class="label">Paket tertahan</div>
            <div class="angka">{{ $tertahan }}</div>
            <small>Transit lebih dari 3 hari</small>
        </div>
    </div>

    <h3 class="dash-judul">Keuangan dan Data</h3>
    <div class="dash-grid">
        <div class="stat">
            <div class="label">Pendapatan bulan ini</div>
            <div class="angka">Rp {{ number_format($pendapatan['total']['total'], 0, ',', '.') }}</div>
            <small>Keuntungan Rp {{ number_format($pendapatan['total']['untung'], 0, ',', '.') }}</small>
        </div>
        <div class="stat">
            <div class="label">COD belum disetor</div>
            <div class="angka">Rp {{ number_format($codBelumDisetor, 0, ',', '.') }}</div>
            <small><a href="/manajer/laporan/cod">Lihat rekap COD</a></small>
        </div>
        <div class="stat">
            <div class="label">Kurir aktif</div>
            <div class="angka">{{ $kurirAktif }}</div>
            <small><a href="/manajer/kurir">Lihat data kurir</a></small>
        </div>
        <div class="stat">
            <div class="label">Jumlah pelanggan</div>
            <div class="angka">{{ $jumlahPelanggan }}</div>
            <small><a href="/manajer/pelanggan">Lihat data pelanggan</a></small>
        </div>
    </div>

    <h3 class="dash-judul">
        Pengiriman Bulan Ini
        <span class="dash-ket">({{ date('d M Y', strtotime($awalBulan)) }} - {{ date('d M Y', strtotime($hariIni)) }}, berdasarkan tanggal paket masuk)</span>
    </h3>
    <table class="otomatis dash-tabel">
        <tr><th>Status</th><th>Jumlah Paket</th></tr>
        @foreach ($pengiriman['baris'] as $b)
            <tr><td>{{ $b['nama'] }}</td><td>{{ $b['jumlah'] }}</td></tr>
        @endforeach
        <tr><th>Total</th><th>{{ $pengiriman['total'] }}</th></tr>
    </table>

    <p><a class="tombol-garis" href="/manajer/laporan">Buka Laporan Lengkap</a></p>
@endsection
