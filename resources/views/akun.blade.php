@extends('layout')
@section('judul', 'Akun Saya')

@section('isi')
    <h2>Akun Saya</h2>

    <div class="kartu" style="max-width:520px">
        <h3>Ganti Password</h3>

        <form method="POST" action="/akun">
            @csrf
            <div class="kolom">
                <label class="teks">Password lama</label>
                <input type="password" name="password_lama" placeholder="********">
            </div>
            <div class="kolom">
                <label class="teks">Password baru</label>
                <input type="password" name="password_baru" placeholder="Minimal 8 karakter">
            </div>
            <div class="kolom">
                <label class="teks">Ulangi password baru</label>
                <input type="password" name="ulangi_password" placeholder="Ulangi password baru">
            </div>

            <button class="biru" type="submit">Simpan</button>
        </form>
    </div>
@endsection
