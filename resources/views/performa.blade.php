@extends('layout')
@section('judul', 'Performa Kurir')

@section('isi')
    <h2>Performa Kurir</h2>
    <table>
        <tr><th>Kurir</th><th>Terkirim</th><th>Gagal Kirim</th><th>% Terkirm</th><th>% Gagal</th></tr>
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