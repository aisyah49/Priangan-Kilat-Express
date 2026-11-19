@extends('layout')
@section('judul', 'Tarif Zona')

@section('isi')
    <style>
        .tarif-tabel { width: 100%; max-width: 860px; }
        .tarif-tabel th, .tarif-tabel td { vertical-align: middle; }
        .tarif-form { display: flex; align-items: center; gap: 8px; margin: 0; }
        .tarif-form input[type=text] { width: 120px; text-align: right; }
        .tarif-ket { font-size: 13px; color: var(--abu); }
    </style>

    <h2>Tarif Zona</h2>

    <p class="tarif-ket">
        @if ($bolehUbah)
            Ubah tarif langsung di kolom, lalu klik Simpan pada baris itu.
        @endif
        Perubahan tarif hanya berlaku untuk paket baru. Paket yang sudah tercatat tetap memakai tarif saat diinput.
    </p>

    <table class="tarif-tabel">
        <tr>
            <th style="width:70px">Zona</th>
            <th>Wilayah</th>
            <th>Tarif per kg (Rp)</th>
            <th>Terakhir diubah</th>
        </tr>
        @foreach ($tarif as $t)
            <tr>
                <td>{{ $t->zona }}</td>
                <td>{{ $t->nama_zona }}</td>
                <td>
                    @if ($bolehUbah)
                        <form class="tarif-form" method="POST" action="/manajer/tarif">
                            @csrf
                            <input type="hidden" name="zona" value="{{ $t->zona }}">
                            <input type="text" name="tarif_per_kg" value="{{ $t->tarif_per_kg }}" inputmode="numeric">
                            <button class="biru" type="submit">Simpan</button>
                        </form>
                    @else
                        Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}
                    @endif
                </td>
                <td>
                    @if ($t->diubah_oleh)
                        {{ $t->pengubah->nama ?? '-' }}, {{ $t->updated_at->format('d-m-Y H:i') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection
