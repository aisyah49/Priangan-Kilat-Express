<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Priangan Kilat Express</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; display: flex; justify-content: center; padding-top: 80px; }
        .kotak { background: white; padding: 30px; width: 320px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h2 { margin-top: 0; text-align: center; }
        label { display: block; margin-top: 12px; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; margin-top: 18px; background: #1d4ed8; color: white; border: 0; border-radius: 4px; cursor: pointer; }
        .error { background: #fee2e2; color: #991b1b; padding: 8px; border-radius: 4px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="kotak">
        <h2>Priangan Kilat Express</h2>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" autofocus>

            <label>Password</label>
            <input type="password" name="password">

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>