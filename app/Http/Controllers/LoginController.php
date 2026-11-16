<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function tampil()
    {
        return view('login');
    }

    public function proses(Request $request)
    {
        $username = trim($request->username);
        $password = $request->password;

        if($username == '' || $password == '') {
            return back()->with('error', 'Username dan password wajib diisi.')
                         ->withInput(['username' => $username]);
        }

        $user = User::where('username', $username)->first();

        //username tidak ada, atau password tidak cocok
        if ($user == null || !Hash::check($password, $user->password)) {
            return back()->with('error', 'Username atau password salah.')
                         ->withInput(['username' => $username]);
        }

        if ($user->user == 'kurir') {
            return back()->with('error', 'Kurir masuk lewat aplikasi Andorid, bukan lewat web.')
                         ->withInput(['username' => $username]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->user == 'Admin') {
            return redirect('/admin/paket');
        }
        return redirect('/manajer/data');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
