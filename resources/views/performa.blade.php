@extends('layout')
@section('judul', 'Performa Kurir')

@section('isi')
    <h2>Performa Kurir</h2>

    <table class="otomatis" style="min-width:640px">
        <tr>
            <th>Kode Kurir</th>
            <th>Terkirim</th>
            <th>Gagal Kirim</th>
            <th>Terkirim (%)</th>
            <th>Gagal Kirim (%)</th>
        </tr>
        @foreach ($baris as $b)
            <tr>
                <td>{{ $b['kode'] }}</td>
                <td>{{ $b['terkirim'] }}</td>
                <td>{{ $b['gagal'] }}</td>
                <td>{{ $b['persen_terkirim'] }}%</td>
                <td>{{ $b['persen_gagal'] }}%</td>
            </tr>
        @endforeach
    </table>
@endsection
