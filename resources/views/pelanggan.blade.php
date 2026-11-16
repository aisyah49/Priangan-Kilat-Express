@extends('layout')
@section('judul', 'Ubah Pelanggan')

@section('isi')
    <h2>Ubah Pelanggan</h2>
    <form method="POST" action="/admin/pelanggan/{{ $pelanggan->id }}/ubah">
        @csrf
        <p>Nama <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}"></p>
        <p>Telepon <input type="text" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}"></p>
        <button class="biru" type="submit">Simpan</button>
        <a href="/admin/pelanggan">Batal</a>
    </form>
@endsection