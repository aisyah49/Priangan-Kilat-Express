@extends('layout')
@section('judul', 'Laporan')

@section('isi')
    <h2>Laporan</h2>

    <form method="GET" action="/manajer/laporan" style="margin-bottom:16px">
        Dari <input type="date" name="dari" value="{{ $dari }}">
        Sampai <input type="date" name="sampai" value="{{ $sampai }}">
        <button class="biru" type="submit">Tampilkan</button>
    </form>

    <h3>Laporan Pengiriman</h3>
    <table>
        <tr><th>Status</th><th>Jumlah Paket</th></tr>
        @foreach ($pengiriman['baris'] as $b)
            <tr><td>{{ $b['nama'] }}</td><td>{{ $b['jumlah'] }}</td></tr>
        @endforeach
        <tr><th>Total</th><th>{{ $pengiriman['total'] }}</th></tr>
    </table>

    <h3>Pendapatan per Zona</h3>
    <table>
        <tr><th>Zona</th><th>Ongkir</th><th>Biaya COD</th><th>Biaya Asuransi</th><th>Total</th></tr>
        @foreach ($pendapatan['baris'] as $b)
            <tr>
                <td>{{ $b['zona'] }}</td>
                <td>Rp {{ number_format($b['ongkir'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($b['biaya_cod'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($b['biaya_asuransi'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($b['total'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr>
            <th>Total</th>
            <th>Rp {{ number_format($pendapatan['total']['ongkir'], 0, ',', '.') }}</th>
            <th>Rp {{ number_format($pendapatan['total']['biaya_cod'], 0, ',', '.') }}</th>
            <th>Rp {{ number_format($pendapatan['total']['biaya_asuransi'], 0, ',', '.') }}</th>
            <th>Rp {{ number_format($pendapatan['total']['total'], 0, ',', '.') }}</th>
        </tr>
    </table>

    <h3>Rekap COD per Kurir <small>(terkirim sampai hari ini, tidak dipengaruhi periode)</small></h3>
    <table>
        <tr><th>Kurir</th><th>Belum Disetor</th><th>Sudah Disetor</th></tr>
        @foreach ($rekapCod as $r)
            <tr>
                <td>{{ $r->kode }}</td>
                <td>Rp {{ number_format($r->belum_disetor, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($r->sudah_disetor, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
@endsection