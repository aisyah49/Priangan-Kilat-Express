<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Pelanggan;

class DataController extends Controller
{
    public function pelanggan()
    {
        $bolehUbah = auth()->user()->user == 'Admin';

        return view('pelanggan-daftar', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'bolehUbah' => $bolehUbah,
        ]);
    }

    public function kurir()
    {
        $bolehUbah = auth()->user()->user == 'Admin';

        return view('kurir-daftar', [
            'kurir'     => Kurir::with('user')->orderBy('kode')->get(),
            'bolehUbah' => $bolehUbah,
        ]);
    }
}