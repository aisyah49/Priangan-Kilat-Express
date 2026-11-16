
@extends('layout')
@section('judul', 'Impor Data')

@section('isi')
    <h2>Impor Data Awal</h2>

    <form method="POST" action="/admin/impor"
          enctype="multipart/form-data" class="kartu">
        @csrf

        <h3>1. Data Kurir</h3>
        <p>
            Berkas kurir (CSV)
            <input type="file" name="kurir" accept=".csv,.txt">
        </p>

        <h3>2. Data Pelanggan</h3>
        <p>
            Berkas pelanggan (CSV)
            <input type="file" name="pelanggan" accept=".csv,.txt">
        </p>

        <h3>3. Data Zona</h3>
        <p>
            Berkas zona (CSV)
            <input type="file" name="zona" accept=".csv,.txt">
        </p>

        <h3>4. Data Paket Histori</h3>
        <p>
            Berkas paket histori (CSV)
            <input type="file" name="paket_histori" accept=".csv,.txt">
        </p>

        <h3>5. Data Paket Dikirim</h3>
        <p>
            Berkas paket dikirim (CSV)
            <input type="file" name="paket_dikirim" accept=".csv,.txt">
        </p>

        <button class="biru" type="submit">Impor Data</button>
    </form>

    @if ($hasil)
        <h3>Hasil Impor</h3>

        <table>
            <tr>
                <th>Berkas</th>
                <th>Dibaca</th>
                <th>Diimpor</th>
                <th>Resi ganda digabung</th>
                <th>Perlu verifikasi</th>
                <th>Dirapikan</th>
                <th>Dilewati</th>
            </tr>

            @foreach ($hasil as $h)
                <tr>
                    <td>{{ $h[0] }}</td>
                    <td>{{ $h[1]['dibaca'] }}</td>
                    <td>{{ $h[1]['diimpor'] }}</td>
                    <td>{{ $h[1]['ganda'] }}</td>
                    <td>{{ $h[1]['verifikasi'] }}</td>
                    <td>{{ $h[1]['dirapikan'] }}</td>
                    <td>{{ $h[1]['dilewati'] }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection