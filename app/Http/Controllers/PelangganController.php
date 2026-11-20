<?php

namespace App\Http\Controllers;

use App\Logika\Telepon;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function index()
    {
        return view('pelanggan-daftar', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'bolehUbah' => auth()->user()->user == 'Admin',
        ]);
    }
    
    public function formBaru()
    {
        return view('pelanggan', ['pelanggan' => new Pelanggan()]);
    }

    public function simpan(Request $request)
    {
        $nama = Str::title(trim($request->nama));
        $telepon = trim($request->telepon);

        if ($nama == '') {
            return back()->withInput()->with('error', 'Nama pelanggan wajib diisi.');
        }
        $pesan = Telepon::cekError($telepon);
        if ($pesan != null) {
            return back()->withInput()->with('error', $pesan);
        }

        $telepon = Telepon::rapikan($telepon);
        if (Pelanggan::where('nama', $nama)->where('telepon', $telepon)->count() > 0) {
            return back()->withInput()->with('error', 'Pelanggan dengan nama dan telepon itu sudah ada.');
        }

        Pelanggan::create(['nama' => $nama, 'telepon' => $telepon]);
        return redirect('/admin/pelanggan')->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    // Dipanggil dari halaman Input Paket (tanpa pindah halaman). Balasannya JSON.
    public function simpanCepat(Request $request)
    {
        $nama = Str::title(trim((string) $request->nama));
        $telepon = trim((string) $request->telepon);

        if ($nama == '') {
            return response()->json(['ok' => false, 'pesan' => 'Nama pelanggan wajib diisi.'], 422);
        }
        $pesan = Telepon::cekError($telepon);
        if ($pesan != null) {
            return response()->json(['ok' => false, 'pesan' => $pesan], 422);
        }

        $telepon = Telepon::rapikan($telepon);
        $pelanggan = Pelanggan::where('nama', $nama)->where('telepon', $telepon)->first();
        $pesanOk = 'Pelanggan ' . $nama . ' sudah dipilih sebagai pengirim.';

        if ($pelanggan == null) {
            $pelanggan = Pelanggan::create(['nama' => $nama, 'telepon' => $telepon]);
            $pesanOk = 'Pelanggan ' . $nama . ' disimpan dan dipilih sebagai pengirim.';
        }

        return response()->json([
            'ok'      => true,
            'id'      => $pelanggan->id,
            'nama'    => $pelanggan->nama,
            'telepon' => $pelanggan->telepon,
            'pesan'   => $pesanOk,
        ]);
    }

    public function formUbah($id)
    {
        return view('pelanggan', ['pelanggan' => Pelanggan::findOrFail($id)]);
    }

    public function ubah(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $nama = Str::title(trim($request->nama));

        if ($nama == '') {
            return back()->withInput()->with('error', 'Nama pelanggan wajib diisi.');
        }
        $pesan = Telepon::cekError($request->telepon);
        if ($pesan != null) {
            return back()->withInput()->with('error', $pesan);
        }

        $pelanggan->nama = $nama;
        $pelanggan->telepon = Telepon::rapikan($request->telepon);
        $pelanggan->save();

        return redirect('/admin/pelanggan')->with('sukses', 'Data pelanggan diperbarui.');
    }
}