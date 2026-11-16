@extends('layout')
@section('judul', 'Tarif Zona')

@section('isi')
    <h2>Tarif Zona</h2>
    <table>
        <tr><th>Zona</th><th>Wilayah</th><th>Tarif per kg</th></tr>
        @foreach ($tarif as $t)
            <tr>
                <td>Zona {{ $t->zona }}</td>
                <td>{{ $t->nama_zona }}</td>
                <td>Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    @if ($bolehUbah)
        <div class="kartu">
            <h3>Ubah Tarif Zona</h3>
            <form method="POST" action="/manajer/tarif">
                @csrf
                <p>Zona
                    <select name="zona">
                        <option value="">-- pilih --</option>
                        @foreach ($tarif as $t)
                            <option value="{{ $t->zona }}">Zona {{ $t->zona }} - {{ $t->nama_zona }}</option>
                        @endforeach
                    </select>
                </p>
                <p>Tarif baru per kg (Rp) <input type="text" name="tarif_per_kg"></p>
                <button class="biru" type="submit">Simpan Tarif</button>
            </form>
            <p><small>Perubahan hanya berlaku untuk paket baru.</small></p>
        </div>
    @endif
@endsection