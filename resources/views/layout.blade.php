<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Priangan Kilat Express</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @php
        $pengguna = auth()->user();
        $admin = $pengguna->user == 'Admin';
        $peran = $admin ? 'Admin' : 'Manajer';
        $on = fn ($pola) => request()->is($pola);
    @endphp

    <div class="bar-atas">
        <a class="merek" href="/">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
            <strong>Priangan Kilat Express</strong>
        </a>

        <div class="pengguna">
            <span class="avatar">{{ strtoupper(substr($peran, 0, 1)) }}</span>
            <span class="nama">{{ $peran }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button class="btn-keluar" type="submit">Keluar</button>
            </form>
        </div>
    </div>

    <div class="isi">
        <div class="menu">
            @if ($admin)
                <a href="/admin/paket" class="{{ ($on('admin/paket') || ($on('admin/paket/*') && !$on('admin/paket/baru'))) ? 'aktif' : '' }}">Daftar Paket</a>
                <a href="/admin/paket/baru" class="{{ $on('admin/paket/baru') ? 'aktif' : '' }}">Input Paket</a>
                <a href="/admin/penugasan" class="{{ $on('admin/penugasan*') ? 'aktif' : '' }}">Penugasan Kurir</a>
                <a href="/admin/setoran-cod" class="{{ $on('admin/setoran-cod*') ? 'aktif' : '' }}">Setoran COD</a>
                <a href="/admin/pelanggan" class="{{ $on('admin/pelanggan*') ? 'aktif' : '' }}">Data Pelanggan</a>
                <a href="/admin/kurir" class="{{ $on('admin/kurir*') ? 'aktif' : '' }}">Data Kurir</a>
                <a href="/admin/impor" class="{{ $on('admin/impor*') ? 'aktif' : '' }}">Impor Data</a>
                <a href="/admin/tarif" class="{{ $on('admin/tarif*') ? 'aktif' : '' }}">Tarif Zona</a>
            @else
                <a href="/manajer/dashboard" class="{{ $on('manajer/dashboard*') ? 'aktif' : '' }}">Dashboard</a>
                <a href="/manajer/laporan" class="{{ ($on('manajer/laporan*') || $on('manajer/performa-kurir*')) ? 'aktif' : '' }}">Laporan</a>
                <a href="/manajer/pelanggan" class="{{ $on('manajer/pelanggan*') ? 'aktif' : '' }}">Data Pelanggan</a>
                <a href="/manajer/kurir" class="{{ $on('manajer/kurir*') ? 'aktif' : '' }}">Data Kurir</a>
                <a href="/manajer/tarif" class="{{ $on('manajer/tarif*') ? 'aktif' : '' }}">Tarif Zona</a>
            @endif

            <a href="/akun" class="{{ $on('akun*') ? 'aktif' : '' }}">Akun Saya</a>
        </div>

        <div class="konten">
            {{-- Halaman yang menaruh pesan di tempat sendiri (Input Paket) mengisi section 'pesan-sendiri' --}}
            @hasSection('pesan-sendiri')
            @else
                @if (session('error'))
                    <div class="error">{{ session('error') }}</div>
                @endif
                @if (session('sukses'))
                    <div class="sukses">{{ session('sukses') }}</div>
                @endif
            @endif

            @if ($on('manajer/laporan*') || $on('manajer/performa-kurir*'))
                <h2>Laporan</h2>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px">
                    <a class="{{ $on('manajer/laporan') ? 'tombol' : 'tombol-garis' }}" href="/manajer/laporan">Pengiriman dan Pendapatan</a>
                    <a class="{{ $on('manajer/laporan/cod') ? 'tombol' : 'tombol-garis' }}" href="/manajer/laporan/cod">Rekap COD</a>
                    <a class="{{ $on('manajer/performa-kurir') ? 'tombol' : 'tombol-garis' }}" href="/manajer/performa-kurir">Performa Kurir</a>
                </div>
            @endif

            @yield('isi')
        </div>
    </div>
</body>
</html>
