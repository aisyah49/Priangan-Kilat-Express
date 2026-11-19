<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Resi - Priangan Kilat Express</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="bar-atas">
        <a class="merek" href="/">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
            <strong>Priangan Kilat Express</strong>
        </a>
    </div>

    <div class="tengah lebar">
        <h1 class="judul-tengah">Cek Resi Paket</h1>

        <form method="GET" action="/cek-resi" class="cari-baris">
            <input type="text" name="resi" placeholder="Nomor resi (contoh PKE-261112-0001)" value="{{ $dicari }}">
            <button class="biru" type="submit" style="min-width:140px">Cek</button>
        </form>

        @if ($tidakAda)
            <div class="error">Nomor resi tidak ditemukan. Periksa kembali nomor resi Anda.</div>
        @endif

        @if ($hasil)
            <div class="kartu">
                <table class="info">
                    <tr><td>No. Resi</td><td>{{ $hasil['no_resi'] }}</td></tr>
                    <tr><td>Telepon penerima</td><td>{{ $hasil['telepon'] }}</td></tr>
                </table>

                <h3 style="margin-top:18px">Riwayat Status</h3>
                <table>
                    <tr><th>Waktu</th><th>Status</th><th>Catatan</th></tr>
                    @foreach ($hasil['riwayat'] as $r)
                        <tr>
                            <td>{{ $r['waktu'] }}</td>
                            <td><span class="lencana s-{{ \Illuminate\Support\Str::slug($r['status'], '_') }}">{{ $r['status'] }}</span></td>
                            <td>{{ $r['catatan'] }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif
    </div>
</body>
</html>
