@extends('layout')
@section('judul', 'Detail Paket')

@section('isi')
    <h2>Paket {{ $paket->no_resi }}</h2>

    {{-- Langkah status --}}
    <div class="kartu">
        @foreach (['diterima', 'transit', 'dikirim', 'terkirim'] as $s)
            <span style="padding:4px 10px; border-radius:12px; margin-right:6px;
                {{ $paket->status == $s ? 'background:#1d4ed8;color:white;' : 'background:#e5e7eb;' }}">
                {{ \App\Models\Paket::STATUS[$s] }}
            </span>
        @endforeach
        @if ($paket->status == 'gagal_kirim' || $paket->status == 'retur')
            <strong style="color:#b91c1c">{{ $paket->namaStatus() }}</strong>
            @if ($paket->status == 'gagal_kirim') (gagal {{ $paket->jumlah_gagal_kirim }}×) @endif
        @endif
    </div>

    <div class="kartu">
        <h3>Informasi Paket</h3>
        <table>
            <tr><td>Pengirim</td><td>{{ $paket->pelanggan->nama ?? '-' }}</td></tr>
            <tr><td>Penerima</td><td>{{ $paket->nama_penerima }} ({{ $paket->telepon_penerima }})</td></tr>
            <tr><td>Alamat</td><td>{{ $paket->alamat_penerima ?? '-' }}</td></tr>
            <tr><td>Kota tujuan</td><td>{{ $paket->kota_tujuan }} (Zona {{ $paket->zona ?? '-' }})</td></tr>
            <tr><td>Berat tertagih</td><td>{{ $paket->berat_tertagih ? $paket->berat_tertagih . ' kg' : '-' }}</td></tr>
            <tr><td>Layanan</td><td>{{ ucfirst($paket->layanan) }}</td></tr>
            <tr><td>COD</td><td>{{ $paket->cod ? 'Rp ' . number_format($paket->nilai_cod, 0, ',', '.') : 'Tidak' }}</td></tr>
            <tr><td>Kurir</td><td>{{ $paket->kurir->kode ?? '-' }}</td></tr>
            <tr><td>Setoran COD</td><td>{{ $paket->cod ? ($paket->sudahDisetor() ? 'Sudah disetor' : 'Belum disetor') : '-' }}</td></tr>
        </table>
    </div>

    {{-- STRUK: hanya membaca angka yang sudah tersimpan --}}
    <div class="kartu" id="struk">
        <h3>Struk</h3>
        <table>
            <tr><td>No. Resi</td><td>{{ $paket->no_resi }}</td></tr>
            <tr><td>Tanggal</td><td>{{ $paket->tanggal_masuk->format('d-m-Y') }}</td></tr>
            <tr><td>Tarif per kg (saat input)</td><td>Rp {{ number_format($paket->tarif_per_kg_saat_input, 0, ',', '.') }}</td></tr>
            <tr><td>Ongkir</td><td>Rp {{ number_format($paket->ongkir, 0, ',', '.') }}</td></tr>
            <tr><td>Biaya COD</td><td>Rp {{ number_format($paket->biaya_cod, 0, ',', '.') }}</td></tr>
            <tr><td>Biaya asuransi</td><td>Rp {{ number_format($paket->biaya_asuransi, 0, ',', '.') }}</td></tr>
            <tr><th>Total</th><th>Rp {{ number_format($paket->totalBayar(), 0, ',', '.') }}</th></tr>
        </table>
        <button class="biru" onclick="window.print()">Cetak Struk</button>
    </div>

    {{-- Ubah status (diproses di tahap 9) --}}
    <div class="kartu">
        <h3>Ubah Status</h3>
        @if ($paket->bolehRetur())
            <p><small>Paket sudah gagal 2×. Pilihan yang berlaku: <b>Retur</b>.</small></p>
        @endif
        <form method="POST" action="/admin/paket/{{ $paket->id }}/status">
            @csrf
            <p>Status baru
                <select name="status_baru">
                    @foreach (\App\Models\Paket::NAMA_STATUS as $kode => $nama)
                        @if ($kode != $paket->status)
                            <option value="{{ $kode }}">{{ $nama }}</option>
                        @endif
                    @endforeach
                </select>
            </p>
            <p>Catatan <input type="text" name="catatan" size="40"></p>
            <button class="biru" type="submit">Simpan Status</button>
        </form>
        <p><small>Untuk menugaskan ke kurir (Dikirim) gunakan menu Penugasan Kurir.</small></p>
    </div>

    <div class="kartu">
        <h3>Riwayat Status</h3>
        <table>
            <tr><th>Waktu</th><th>Status</th><th>Pelaku</th><th>Catatan</th></tr>
            @foreach ($paket->riwayat as $r)
                <tr>
                    <td>{{ $r->waktu->format('d-m-Y H:i') }}</td>
                    <td>{{ \App\Models\Paket::NAMA_STATUS[$r->status_baru] }}</td>
                    <td>{{ $r->pelaku_peran }}{{ $r->pelaku ? ' (' . $r->pelaku->username . ')' : '' }}</td>
                    <td>{{ $r->catatan }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection