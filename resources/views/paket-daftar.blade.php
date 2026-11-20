@extends('layout')
@section('judul', 'Daftar Paket')

@section('isi')
    <h2>Daftar Paket</h2>

    <form method="GET" action="/admin/paket" class="filter-baris">
        <div>
            <label class="teks">Status</label>
            <select name="status">
                <option value="">Semua</option>
                @foreach (\App\Models\Paket::STATUS as $kode => $nama)
                    <option value="{{ $kode }}" {{ request('status') == $kode ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="teks">Cari</label>
            <input type="text" name="cari" placeholder="No. resi, nama, telepon, atau kode kurir"
                   value="{{ request('cari') }}" style="width:340px">
        </div>
        <button class="biru" type="submit">Tampilkan</button>
    </form>

    <div class="legenda">
        <div><span class="ikon">!</span> = Tertahan: Transit lebih dari 3 hari belum ditugaskan ke kurir (jumlah hari tampil di kolom Status)</div>
        <div><span class="ikon">?</span> = Perlu verifikasi (berat belum ada)</div>
    </div>

    <table>
        <tr>
            <th style="width:44px"></th>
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
                <td>
                    @if ($p->tertahan())
                        <span class="ikon">!</span>
                    @elseif ($p->berat_aktual == null)
                        <span class="ikon">?</span>
                    @endif
                </td>
                <td>{{ $p->no_resi }}</td>
                <td>{{ $p->nama_penerima }}</td>
                <td>{{ $p->kota_tujuan }}</td>
                <td>{{ $p->zona ?? '-' }}</td>
                <td>{{ $p->berat_tertagih ? ($p->berat_tertagih + 0) . ' kg' : '-' }}</td>
                <td>{{ ucfirst($p->layanan) }}</td>
                <td>
                    <span class="lencana s-{{ $p->status }}">{{ \App\Models\Paket::STATUS[$p->status] }}</span>
                    @if ($p->tertahan())
                        <br><span class="lencana s-gagal_kirim" style="margin-top:4px">Tertahan {{ $p->hariTertahan() }} hari</span>
                    @endif
                </td>
                <td>{{ $p->kurir->kode ?? '-' }}</td>
                <td class="aksi">
                    <a href="/admin/paket/{{ $p->no_resi }}">
                        {{ ($p->status == 'diterima' || $p->status == 'gagal_kirim') ? 'Ubah status' : 'Detail' }}
                    </a>
                </td>
            </tr>
        @endforeach

        @if ($paket->count() == 0)
            <tr>
                <td colspan="10">
                    {{ (request('cari') != '' || request('status') != '') ? 'Tidak ada paket yang cocok dengan pencarian.' : 'Belum ada paket.' }}
                </td>
            </tr>
        @endif
    </table>

    <div class="halaman">
        @if ($paket->previousPageUrl())
            <a href="{{ $paket->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif
        <span>Halaman {{ $paket->currentPage() }} dari {{ $paket->lastPage() }}</span>
        @if ($paket->nextPageUrl())
            <a href="{{ $paket->nextPageUrl() }}">Berikutnya &raquo;</a>
        @endif
    </div>
@endsection