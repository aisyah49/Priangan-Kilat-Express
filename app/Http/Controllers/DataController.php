<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Pelanggan;

class DataController extends Controller
{
    public function index()
    {
        $bolehUbah = auth()->user()->user == 'Admin';

        return view('data', [
            'kurir'     => Kurir::with('user')->orderBy('kode')->get(),
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'bolehUbah' => $bolehUbah,
        ]);
    }
}
