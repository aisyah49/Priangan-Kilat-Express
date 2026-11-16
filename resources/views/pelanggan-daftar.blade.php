@extends('layout')
@section('judul', 'Data Pelanggan')

@section('isi')
    <h2>Data Pelanggan</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>Telepon</th>
            @if ($bolehUbah)
                <th>Aksi</th>
            @endif
        </tr>
        @foreach ($pelanggan as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->telepon }}</td>
                @if ($bolehUbah)
                    <td><a href="/admin/pelanggan/{{ $p->id }}/ubah">Ubah</a></td>
                @endif
            </tr>
        @endforeach
    </table>

    @if ($bolehUbah)
        <div class="kartu">
            <h3>Tambah Pelanggan</h3>
            <form method="POST" action="/admin/pelanggan">
                @csrf
                <p>Nama <input type="text" name="nama" value="{{ old('nama') }}"></p>
                <p>Telepon <input type="text" name="telepon" value="{{ old('telepon') }}"></p>
                <button class="biru" type="submit">Simpan Pelanggan</button>
            </form>
        </div>
    @endif
@endsection