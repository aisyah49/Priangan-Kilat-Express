<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginKurirController extends Controller
{
    public function login(Request $request)
    {
        $kode     = trim((string) $request->kode);
        $password = (string) $request->password;

        if ($kode == '' || $password == '') {
            return response()->json(['pesan' => 'Kode kurir dan password wajib diisi.'], 422);
        }

        $user = User::where('username', $kode)->where('user', 'kurir')->first();

        if ($user == null || !Hash::check($password, $user->password)) {
            return response()->json(['pesan' => 'Kode kurir atau password salah.'], 401);
        }

        if (!$user->aktif) {
            return response()->json(['pesan' => 'Akun kurir nonaktif. Hubungi Admin.'], 403);
        }

        $kurir = Kurir::where('user_id', $user->id)->first();

        $token = $user->createToken('apk-kurir')->plainTextToken;

        return response()->json([
            'token'                => $token,
            'wajib_ganti_password' => (bool) $user->wajib_ganti_password,
            'kurir'                => [
                'kode' => $user->username,
                'nama' => $user->nama,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['pesan' => 'Berhasil keluar.']);
    }

    public function gantiPassword(Request $request)
    {
        $user = $request->user();
        $baru = (string) $request->password_baru;

        if ($baru == '') {
            return response()->json(['pesan' => 'Password baru wajib diisi.'], 422);
        }

        if (strlen($baru) < 8) {
            return response()->json(['pesan' => 'Password baru minimal 8 karakter.'], 422);
        }

        if ($user->wajib_ganti_password) {
            if (Hash::check($baru, $user->password)) {
                return response()->json(['pesan' => 'Password baru harus berbeda dari password sementara.'], 422);
            }
        } else {
            if ((string) $request->password_lama == '') {
                return response()->json(['pesan' => 'Password lama wajib diisi.'], 422);
            }
            if (!Hash::check($request->password_lama, $user->password)) {
                return response()->json(['pesan' => 'Password lama salah.'], 422);
            }
            if ($request->password_lama == $baru) {
                return response()->json(['pesan' => 'Password baru harus berbeda dari password lama.'], 422);
            }
        }

        $user->password = $baru;
        $user->wajib_ganti_password = false;
        $user->save();

        return response()->json(['pesan' => 'Password berhasil diganti.']);
    }
}