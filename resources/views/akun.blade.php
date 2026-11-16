@extends('layout')
@section('judul', 'Akun Saya')

@section('isi')
    <h2>Ganti Password</h2>
    <form method="POST" action="/akun" style="max-width:320px">
        @csrf
        <p>Password lama<br><input type="password" name="password_lama" style="width:100%"></p>
        <p>Password baru (minimal 8 karakter)<br><input type="password" name="password_baru" style="width:100%"></p>
        <p>Ulangi password baru<br><input type="password" name="ulangi_password" style="width:100%"></p>
        <button class="biru" type="submit">Simpan</button>
    </form>

@endsection