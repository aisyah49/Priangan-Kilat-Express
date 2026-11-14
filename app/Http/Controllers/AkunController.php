<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function tampil()
    {
        return view('akun');
    }

    public function simpan(Request $request)
    {
        $user = $request->user();

        if ($request->password_lama == '' || $request->password_baru == '') {
            return back()->with('error', 'Semua kolom wajib diisi.');
        }

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        if (strlen($request->password_baru) < 8) {
            return back()->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($request->password_baru == $request->password_lama) {
            return back()->with('error', 'Password baru harus berbeda dari password lama.');
        }

        if ($request->password_baru != $request->ulangi_password) {
            return back()->with('error', 'Ulangi password tidak sama.');
        }

        $user->password = $request->password_baru;
        $user->wajib_ganti_password = false;
        $user->save();

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}
