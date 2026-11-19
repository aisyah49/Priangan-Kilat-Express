@extends('layout')
@section('judul', $pelanggan->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan')

@section('isi')
    <h2>{{ $pelanggan->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan' }}</h2>

    <div class="kartu" style="max-width:560px">
        <form method="POST" action="{{ $pelanggan->exists ? '/admin/pelanggan/' . $pelanggan->id . '/ubah' : '/admin/pelanggan' }}">
            @csrf

            <div class="kolom">
                <label class="teks">Nama</label>
                <input type="text" name="nama" placeholder="Nama pelanggan" value="{{ old('nama', $pelanggan->nama) }}">
            </div>

            <div class="kolom">
                <label class="teks">Telepon</label>
                <input type="text" name="telepon" placeholder="08xxxxxxxxxx" value="{{ old('telepon', $pelanggan->telepon) }}">
            </div>

            <button class="biru" type="submit">Simpan</button>
            <a class="tombol-garis" href="/admin/pelanggan">Batal</a>
        </form>
    </div>
@endsection
