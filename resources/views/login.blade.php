<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Priangan Kilat Express</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="bar-atas">
        <span class="merek">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
            <strong>Priangan Kilat Express</strong>
        </span>
    </div>

    <div class="tengah">
        <div class="kartu login">
            <img class="logo-besar" src="{{ asset('img/logo.png') }}" alt="Logo">
            <h1>Priangan Kilat Express</h1>

            @if (session('error'))
                <div class="error" style="text-align:left">{{ session('error') }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="kolom">
                    <label class="teks">Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" value="{{ old('username') }}" autofocus>
                </div>

                <div class="kolom">
                    <label class="teks">Password</label>
                    <input type="password" name="password" placeholder="Masukkan password">
                </div>

                <button class="biru" type="submit">Masuk</button>
            </form>

            <p style="margin:18px 0 0">Pelanggan? <a href="/cek-resi">Cek Resi di sini</a></p>
        </div>
    </div>
</body>
</html>
