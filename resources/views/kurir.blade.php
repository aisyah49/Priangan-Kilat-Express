
@extends('layout')
@section('judul', 'Ubah Kurir')

@section('isi')
    <h2>Ubah Kurir {{ $kurir->kode }}</h2>

    <form method="POST" action="/admin/kurir/{{ $kurir->id }}/ubah">
        @csrf

        <p>
            Kode kurir
            <input type="text" value="{{ $kurir->kode }}" disabled>
        </p>

        <p>
            Nama
            <input type="text" name="nama"
                value="{{ old('nama', $kurir->user->nama) }}">
        </p>

        <p>
            Telepon
            <input type="text" name="telepon"
                value="{{ old('telepon', $kurir->telepon) }}">
        </p>

        <button class="biru" type="submit">Simpan</button>
        <a href="/admin/kurir">Batal</a>
    </form>
@endsection