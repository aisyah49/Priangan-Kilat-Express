@extends('layout')
@section('judul', 'Impor Data')

@section('isi')
    <h2>Impor Data Awal (CSV)</h2>

    <form method="POST" action="/admin/impor" enctype="multipart/form-data" class="kartu" style="max-width:640px">
        @csrf

        <div class="kolom">
            <label class="teks">1. Data kurir</label>
            <input type="file" name="kurir" accept=".csv,.txt">
        </div>

        <div class="kolom">
            <label class="teks">2. Data pelanggan</label>
            <input type="file" name="pelanggan" accept=".csv,.txt">
        </div>

        <div class="kolom">
            <label class="teks">3. Data zona</label>
            <input type="file" name="zona" accept=".csv,.txt">
        </div>

        <div class="kolom">
            <label class="teks">4. Data paket historis</label>
            <input type="file" name="paket_histori" accept=".csv,.txt">
        </div>

        <div class="kolom">
            <label class="teks">5. Data paket dikirim</label>
            <input type="file" name="paket_dikirim" accept=".csv,.txt">
        </div>

        <button class="biru" type="submit">Impor</button>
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
