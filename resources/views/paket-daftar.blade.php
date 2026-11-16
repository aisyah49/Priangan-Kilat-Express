@extends('layout')
@section('judul', 'Daftar Paket')

@section('isi')
    <h2>Daftar Paket</h2>

    <div class="kartu">
        <form method="GET" action="/admin/paket">
            Status
            <select name="status">
                <option value="">Semua</option>
                @foreach (\App\Models\Paket::STATUS as $kode => $nama)
                    <option value="{{ $kode }}" {{ request('status') == $kode ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            Cari resi <input type="text" name="cari" value="{{ request('cari') }}">
            <button class="biru" type="submit">Tampilkan</button>
            <a href="/admin/paket/baru">+ Input Paket</a>
        </form>
    </div>

    <table>
        <tr>
            <th>No. Resi</th>
            <th>Penerima</th>
            <th>Kota Tujuan</th>
            <th>Zona</th>
            <th>Berat</th>
            <th>Layanan</th>
            <th>Status</th>
            <th>Kurir</th>
            <th>Aksi</th>
        </tr>

        @foreach ($paket as $p)
            <tr>
                <td>{{ $p->no_resi }}</td>
                <td>{{ $p->nama_penerima }}</td>
                <td>{{ $p->kota_tujuan }}</td>
                <td>{{ $p->zona ?? '-' }}</td>
                <td>
                    {{ $p->berat_tertagih ? $p->berat_tertagih . ' kg' : '-' }}
                    @if ($p->berat_aktual == null) ? @endif
                </td>
                <td>{{ ucfirst($p->layanan) }}</td>
                <td>
                    {{ \App\Models\Paket::STATUS[$p->status] }}
                    @if ($p->tertahan()) ! @endif
                </td>
                <td>{{ $p->kurir->kode ?? '-' }}</td>
                <td>
                    <a href="/admin/paket/{{ $p->no_resi }}">
                        {{ ($p->status == 'diterima' || $p->status == 'gagal_kirim') ? 'Ubah status' : 'Detail' }}
                    </a>
                </td>
            </tr>
        @endforeach

        @if ($paket->count() == 0)
            <tr><td colspan="9">Belum ada paket.</td></tr>
        @endif
    </table>

    <p>
        @if ($paket->previousPageUrl())
            <a href="{{ $paket->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif
        Halaman {{ $paket->currentPage() }} dari {{ $paket->lastPage() }}
        @if ($paket->nextPageUrl())
            <a href="{{ $paket->nextPageUrl() }}">Berikutnya &raquo;</a>
        @endif
    </p>

    <p><small>! = status Transit lebih dari 3 hari. ? = berat belum ada.</small></p>
@endsection