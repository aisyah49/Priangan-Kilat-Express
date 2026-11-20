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
        @if ($bolehUbah)
            Modal per kg adalah perkiraan biaya pengiriman yang dikeluarkan perusahaan; dipakai untuk menghitung keuntungan di Laporan.
        @endif
        Perubahan tarif hanya berlaku untuk paket baru. Paket yang sudah tercatat tetap memakai tarif saat diinput.
    </p>

    <table class="tarif-tabel">
        <tr>
            <th style="width:70px">Zona</th>
            <th>Wilayah</th>
            <th>Tarif per kg (Rp)</th>
            @if ($bolehUbah)
                <th>Modal per kg (Rp)</th>
            @endif
            <th>Terakhir diubah</th>
        </tr>
        @foreach ($tarif as $t)
            <tr>
                <td>{{ $t->zona }}</td>
                <td>{{ $t->nama_zona }}</td>
                @if ($bolehUbah)
                    <td>
                        <form id="form-zona-{{ $t->zona }}" method="POST" action="/manajer/tarif" style="display:none">
                            @csrf
                            <input type="hidden" name="zona" value="{{ $t->zona }}">
                        </form>
                        <input form="form-zona-{{ $t->zona }}" type="text" name="tarif_per_kg" value="{{ $t->tarif_per_kg }}" inputmode="numeric" style="width:120px;text-align:right">
                    </td>
                    <td>
                        <div class="tarif-form">
                            <input form="form-zona-{{ $t->zona }}" type="text" name="modal_per_kg" value="{{ $t->modal_per_kg }}" inputmode="numeric" style="width:120px;text-align:right">
                            <button form="form-zona-{{ $t->zona }}" class="biru" type="submit">Simpan</button>
                        </div>
                    </td>
                @else
                    <td>Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}</td>
                @endif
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
