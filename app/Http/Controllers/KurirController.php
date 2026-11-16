
<?php

namespace App\Http\Controllers;

use App\Logika\Telepon;
use App\Models\Kurir;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $kode = strtoupper(trim($request->kode));
        $nama = trim($request->nama);
        $telepon = trim($request->telepon);
        $password = $request->password_sementara;

        if (!preg_match('/^KUR-[0-9]{2,}$/', $kode)) {
            return back()->withInput()->with(
                'error',
                'Kode kurir harus berbentuk KUR-01.'
            );
        }

        if ($nama === '') {
            return back()->withInput()->with(
                'error',
                'Nama kurir wajib diisi.'
            );
        }

        if (User::where('username', $kode)->exists()) {
            return back()->withInput()->with(
                'error',
                'Kode kurir sudah dipakai.'
            );
        }

        $pesan = Telepon::cekError($telepon);

        if ($pesan !== null) {
            return back()->withInput()->with('error', $pesan);
        }

        if (strlen($password) < 8) {
            return back()->withInput()->with(
                'error',
                'Password sementara minimal 8 karakter.'
            );
        }

        DB::transaction(function () use ($kode, $nama, $telepon, $password) {
            $user = User::create([
                'username' => $kode,
                'nama' => $nama,
                'password' => $password,
                'user' => 'kurir',
                'aktif' => true,
                'wajib_ganti_password' => true,
            ]);

            Kurir::create([
                'user_id' => $user->id,
                'kode' => $kode,
                'telepon' => Telepon::rapikan($telepon),
            ]);
        });

        return back()->with(
            'sukses',
            'Kurir ' . $kode . ' berhasil ditambahkan.'
        );
    }

    public function formUbah($id)
    {
        $kurir = Kurir::with('user')->findOrFail($id);

        return view('kurir', ['kurir' => $kurir]);
    }

    public function ubah(Request $request, $id)
    {
        $kurir = Kurir::with('user')->findOrFail($id);

        $nama = trim($request->nama);
        $telepon = trim($request->telepon);

        if ($nama === '') {
            return back()->withInput()->with(
                'error',
                'Nama kurir wajib diisi.'
            );
        }

        $pesan = Telepon::cekError($telepon);

        if ($pesan !== null) {
            return back()->withInput()->with('error', $pesan);
        }

        $kurir->user->nama = $nama;
        $kurir->user->save();

        $kurir->telepon = Telepon::rapikan($telepon);
        $kurir->save();

        return redirect('/admin/kurir')->with(
            'sukses',
            'Data kurir berhasil diperbarui.'
        );
    }

    public function nonaktifkan($id)
    {
        $kurir = Kurir::with('user')->findOrFail($id);

        if ($kurir->jumlahDikirim() > 0) {
            return back()->with(
                'error',
                'Kurir yang masih membawa paket Dikirim tidak dapat dinonaktifkan.'
            );
        }

        $kurir->user->aktif = false;
        $kurir->user->save();

        return back()->with(
            'sukses',
            'Kurir ' . $kurir->kode . ' dinonaktifkan.'
        );
    }

    public function aktifkan($id)
    {
        $kurir = Kurir::with('user')->findOrFail($id);

        $kurir->user->aktif = true;
        $kurir->user->save();

        return back()->with(
            'sukses',
            'Kurir ' . $kurir->kode . ' diaktifkan.'
        );
    }

    public function resetPassword(Request $request)
    {
        $kurir = Kurir::with('user')->find($request->kurir_id);

        if ($kurir === null) {
            return back()->with('error', 'Pilih kurir terlebih dahulu.');
        }

        if (strlen($request->password_sementara) < 8) {
            return back()->with(
                'error',
                'Password sementara minimal 8 karakter.'
            );
        }

        $kurir->user->password = $request->password_sementara;
        $kurir->user->wajib_ganti_password = true;
        $kurir->user->save();

        return back()->with(
            'sukses',
            'Password kurir ' . $kurir->kode . ' direset.'
        );
    }
}