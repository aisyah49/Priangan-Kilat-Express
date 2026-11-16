<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Resi - Priangan Kilat Express</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; display: flex; justify-content: center; padding: 40px 12px; }
        .kotak { background: white; padding: 24px; width: 520px; max-width: 100%; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        input { padding: 8px; width: 65%; }
        button { padding: 9px 16px; background: #1d4ed8; color: white; border: 0; border-radius: 4px; cursor: pointer; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #e5e7eb; }
        .error { background: #fee2e2; color: #991b1b; padding: 8px; border-radius: 4px; margin-top: 12px; }
    </style>
</head>
<body>
    <div class="kotak">
        <h2>Cek Resi</h2>
        <form method="GET" action="/cek-resi">
            <input type="text" name="resi" placeholder="PKE-261112-0001" value="{{ $dicari }}">
            <button type="submit">Cek</button>
        </form>

        @if ($tidakAda)
            <div class="error">Nomor resi tidak ditemukan. Periksa kembali nomor resi Anda.</div>
        @endif

        @if ($hasil)
            <p><b>{{ $hasil['no_resi'] }}</b><br>Telepon penerima: {{ $hasil['telepon'] }}</p>
            <table>
                <tr><th>Waktu</th><th>Status</th><th>Catatan</th></tr>
                @foreach ($hasil['riwayat'] as $r)
                    <tr>
                        <td>{{ $r['waktu'] }}</td>
                        <td>{{ $r['status'] }}</td>
                        <td>{{ $r['catatan'] }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
</body>
</html>