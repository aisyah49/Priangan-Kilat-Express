<?php

namespace App\Http\Controllers;

use App\Logika\Telepon;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\User;
use Illuminate\Http\Request;

class KurirController extends Controller
{
     public function index()
    {
        return view('kurir-daftar', [
            'kurir' => Kurir::with('user')->orderBy('kode')->get(),
            'bolehUbah' => auth()->user()->user == 'Admin',
        ]);
    }
    
    public function simpan(Request $request)
    {
        $kode     = strtoupper(trim($request->kode));
        $telepon  = trim($request->telepon);
        $password = $request->password_sementara;

        if (!preg_match('/^KUR-[0-9]{2,}$/', $kode)) {
            return back()->withInput()->with('error', 'Kode kurir harus berbentuk KUR-01 (KUR- lalu angka).');
        }

        if (User::where('username', $kode)->count() > 0) {
            return back()->withInput()->with('error', 'Kode kurir sudah dipakai.');
        }
        $pesan = Telepon::cekError($telepon);
        if ($pesan != null) {
            return back()->withInput()->with('error', $pesan);
        }
        if (strlen($password) < 8) {
            return back()->withInput()->with('error', 'Password sementara minimal 8 karakter.');
        }

        $user = User::create([
            'username'             => $kode,
            'nama'                 => $kode,
            'password'             => $password,
            'user'                 => 'kurir',
            'aktif'                => true,
            'wajib_ganti_password' => true,
        ]);
        Kurir::create([
            'user_id' => $user->id,
            'kode'    => $kode,
            'telepon' => Telepon::rapikan($telepon),
        ]);

        return back()->with('sukses', 'Kurir ' . $kode . ' berhasil ditambahkan.');
    }

    public function formUbah($id)
    {
        $kurir = Kurir::findOrFail($id);
        return view('kurir', ['kurir' => $kurir]);
    }

    public function ubah(Request $request, $id)
    {
        $kurir = Kurir::findOrFail($id);
        
        $pesan = Telepon::cekError($request->telepon);
        if ($pesan != null){
            return back()->withInput()->with('error', $pesan);
        }

        $kurir->telepon = Telepon::rapikan($request->telepon);
        $kurir->save();

        return redirect('/admin/kurir')->with('sukses', 'Data kurir diperbarui.');
    }

    public function nonaktifkan($id)
    {
        $kurir = Kurir::with('user')->findOrFail($id);

        if ($kurir->jumlahDikirim() > 0) {
            return back()->with('error', 'Kurir yang masih membawa paket Dikirim tidak dapat dinonaktifkan.');
        }

        $kurir->user->aktif = false;
        $kurir->user->save();

        return back()->with('sukses', 'Kurir ' . $kurir->kode . ' dinonaktifkan.');
    }

    public function aktifkan($id)
    {
        $kurir = Kurir::with('user')->findOrFail($id);
        $kurir->user->aktif = true;
        $kurir->user->save();

        return back()->with('sukses', 'Kurir ' . $kurir->kode . ' diaktifkan.');
    }

    public function resetPassword(Request $request)
    {
        $kurir = Kurir::with('user')->find($request->kurir_id);
        if ($kurir == null){
            return back()->with('error', 'Pilih kurir terlebih dahulu.');
        }
        if (strlen($request->password_sementara) < 8) {
            return back()->with('error', 'Password sementara minimal 8 karakter.');
        }

        $kurir->user->password = $request->password_sementara;
        $kurir->user->wajib_ganti_password = true;
        $kurir->user->save();

        return back()->with('sukses', 'Password kurir ' . $kurir->kode . ' direset.');
    }
}
