<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Priangan Kilat Express</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; }
        .atas { background: #1d4ed8; color: white; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; }
        .atas form { margin: 0; }
        .atas button { background: white; color: #1d4ed8; border: 0; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
        .isi { display: flex; }
        .menu { width: 220px; background: white; min-height: calc(100vh - 52px); padding: 10px 0; }
        .menu a { display: block; padding: 10px 20px; color: #111; text-decoration: none; }
        .menu a:hover { background: #e5e7eb; }
        .konten { flex: 1; padding: 20px; }
        .error { background: #fee2e2; color: #991b1b; padding: 8px; border-radius: 4px; margin-bottom: 10px; }
        .sukses { background: #dcfce7; color: #166534; padding: 8px; border-radius: 4px; margin-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #e5e7eb; }
        .kartu { background: white; padding: 16px; border-radius: 6px; margin-bottom: 16px; }
        input, select { padding: 6px; }
        button.biru { background: #1d4ed8; color: white; border: 0; padding: 7px 14px; border-radius: 4px; cursor: pointer; }
        button.merah { background: #b91c1c; color: white; border: 0; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="atas">
        <strong>Priangan Kilat Express</strong>
        <div>
            {{ auth()->user()->nama }} ({{ auth()->user()->user }})
            <form method="POST" action="/logout" style="display:inline">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </div>

    <div class="isi">
        <div class="menu">
            @if (auth()->user()->user == 'Admin')
                <a href="/admin/paket">Daftar Paket</a>
                <a href="/admin/paket/baru">Input Paket</a>
                <a href="/admin/penugasan">Penugasan Kurir</a>
                <a href="/admin/setoran-cod">Setoran COD</a>
                <a href="/admin/pelanggan">Data Pelanggan</a>
                <a href="/admin/kurir">Data Kurir</a>
                <a href="/admin/impor">Impor Data</a>
                <a href="/admin/tarif">Tarif Zona</a>
            @endif

            @if (auth()->user()->user == 'Manager')
                <a href="/manajer/data">Data Pelanggan</a>
                <a href="/manajer/kurir">Data Kurir</a>
                <a href="/manajer/tarif">Tarif Zona</a>
                <a href="/manajer/laporan">Laporan</a>
                <a href="/manajer/performa-kurir">Performa Kurir</a>
            @endif

            <a href="/akun">Akun Saya</a>
        </div>

        <div class="konten">
            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif
            @if (session('sukses'))
                <div class="sukses">{{ session('sukses') }}</div>
            @endif

            @yield('isi')
        </div>
    </div>
</body>
</html>