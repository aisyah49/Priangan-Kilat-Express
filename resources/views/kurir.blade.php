@extends('layout')
@section('judul', 'Ubah Kurir')

@section('isi')
    <h2>Ubah Kurir {{ $kurir->kode }}</h2>

    <div class="kartu" style="max-width:560px">
        <form method="POST" action="/admin/kurir/{{ $kurir->id }}/ubah">
            @csrf

            <div class="kolom">
                <label class="teks">Kode kurir</label>
                <input type="text" value="{{ $kurir->kode }}" disabled>
            </div>

            <div class="kolom">
                <label class="teks">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $kurir->user->nama) }}">
            </div>

            <div class="kolom">
                <label class="teks">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $kurir->telepon) }}">
            </div>

            <button class="biru" type="submit">Simpan</button>
            <a class="tombol-garis" href="/admin/kurir">Batal</a>
        </form>
    </div>
@endsection
