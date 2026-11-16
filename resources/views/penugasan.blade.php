@extends('layout')
@section('judul', 'Penugasan Kurir')

@section('isi')
    <h2>Penugasan Kurir</h2>

    <form method="GET" action="/admin/penugasan" style="margin-bottom:12px">
        Filter kota:
        <select name="kota" onchange="this.form.submit()">
            <option value="">Semua kota</option>
            @foreach ($daftarKota as $k)
                <option value="{{ $k }}" {{ request('kota') == $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>
    </form>

    <form method="POST" action="/admin/penugasan">
        @csrf
        <p>Pilih kurir:
            <select name="kurir_id">
                <option value="">-- pilih kurir --</option>
                @foreach ($kurir as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->kode }} · {{ $k->user->aktif ? 'Aktif' : 'Nonaktif' }} · {{ $k->jumlahDikirim() }}/{{ $k->batas_paket }}
                    </option>
                @endforeach
            </select>
        </p>

        <table>
            <tr><th></th><th>No. Resi</th><th>Penerima</th><th>No. Telepon</th><th>Kota</th><th>Status</th><th>Gagal</th></tr>
            @foreach ($paket as $p)
                <tr>
                    <td><input type="checkbox" name="paket_id[]" value="{{ $p->id }}"></td>
                    <td>{{ $p->no_resi }}</td>
                    <td>{{ $p->nama_penerima }}</td>
                    <td>{{ $p->telepon_penerima }}</td>
                    <td>{{ $p->kota_tujuan }}</td>
                    <td>{{ $p->namaStatus() }}</td>
                    <td>{{ $p->jumlah_gagal_kirim }}×</td>
                </tr>
            @endforeach
        </table>

        <p><button class="biru" type="submit">Tugaskan</button></p>
    </form>
@endsection