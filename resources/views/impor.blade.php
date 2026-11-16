@extends('layout')
@section('judul', 'Impor Data')

@section('isi')
    <h2>Impor Data Awal</h2>

    <form method="POST" action="/admin/impor" enctype="multipart/form-data" class="kartu">
        @csrf
        <p>Berkas kurir (CSV) <input type="file" name="kurir" accept=".csv,.txt"></p>
        <p>Berkas pelanggan (CSV) <input type="file" name="pelanggan" accept=".csv,.txt"></p>
        <p>Berkas paket historis (CSV) <input type="file" name="paket" accept=".csv,.txt"></p>
        <button class="biru" type="submit">Impor</button>
    </form>

    @if ($hasil)
        <h3>Hasil Impor</h3>
        <table>
            <tr>
                <th>Berkas</th><th>Dibaca</th><th>Diimpor</th><th>Resi ganda digabung</th>
                <th>Perlu verifikasi</th><th>Dirapikan</th><th>Dilewati</th>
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