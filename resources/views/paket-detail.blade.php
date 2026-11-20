@extends('layout')
@section('judul', 'Detail Paket')

@section('isi')
    <h2>Ubah Status Paket {{ $paket->no_resi }}</h2>

    {{-- Alur status: status saat ini berwarna biru --}}
    <div class="alur">
        <span class="pil {{ $paket->status == 'diterima' ? 'aktif' : '' }}" style="grid-column:1;grid-row:1">Diterima</span>
        <span class="panah" style="grid-column:2;grid-row:1">&rarr;</span>
        <span class="pil {{ $paket->status == 'transit' ? 'aktif' : '' }}" style="grid-column:3;grid-row:1">Transit</span>
        <span class="panah" style="grid-column:4;grid-row:1">&rarr;</span>
        <span class="pil {{ $paket->status == 'dikirim' ? 'aktif' : '' }}" style="grid-column:5;grid-row:1">Dikirim</span>
        <span class="panah" style="grid-column:6;grid-row:1">&rarr;</span>
        <span class="pil {{ $paket->status == 'terkirim' ? 'aktif' : '' }}" style="grid-column:7;grid-row:1">Terkirim</span>

        <span class="panah" style="grid-column:5;grid-row:2">&darr;</span>

        <span class="catatan-alur" style="grid-row:3">
            Gagal Kirim kurang dari 2 kali: kirim ulang lewat menu Penugasan Kurir.
            @if ($paket->status == 'gagal_kirim')
                <br>(sudah gagal {{ $paket->jumlah_gagal_kirim }}&times;)
            @endif
        </span>
        <span class="pil {{ $paket->status == 'gagal_kirim' ? 'aktif' : '' }}" style="grid-column:5;grid-row:3">Gagal Kirim</span>
        <span class="panah" style="grid-column:6;grid-row:3">&rarr;</span>
        <span class="pil {{ $paket->status == 'retur' ? 'aktif' : '' }}" style="grid-column:7;grid-row:3">Retur</span>
    </div>

    <div class="dua-kolom">
        <div class="kartu">
            <h3>Informasi Paket</h3>
            <table class="info">
                <tr><td>No. Resi</td><td>{{ $paket->no_resi }}</td></tr>
                <tr><td>Pengirim</td><td>{{ $paket->pelanggan->nama ?? '-' }}</td></tr>
                <tr><td>Penerima</td><td>{{ $paket->nama_penerima }}</td></tr>
                <tr><td>Telepon</td><td>{{ $paket->telepon_penerima }}</td></tr>
                <tr><td>Alamat</td><td>{{ $paket->alamat_penerima ?? '-' }}</td></tr>
                <tr><td>Kota tujuan</td><td>{{ $paket->kota_tujuan }} (Zona {{ $paket->zona ?? '-' }})</td></tr>
                <tr><td>Berat</td><td>{{ $paket->berat_tertagih ? ($paket->berat_tertagih + 0) . ' kg' : '-' }}</td></tr>
                <tr><td>Ukuran (p x l x t)</td><td>{{ $paket->panjang ? ($paket->panjang + 0) . ' x ' . ($paket->lebar + 0) . ' x ' . ($paket->tinggi + 0) . ' cm' : '-' }}</td></tr>
                <tr><td>Layanan</td><td>{{ ucfirst($paket->layanan) }}</td></tr>
                <tr><td>Ongkir</td><td>Rp {{ number_format($paket->ongkir, 0, ',', '.') }}</td></tr>
                <tr><td>Nilai COD</td><td>{{ $paket->cod ? 'Rp ' . number_format($paket->nilai_cod, 0, ',', '.') : '-' }}</td></tr>
                <tr><td>Asuransi</td><td>{{ $paket->asuransi ? 'Ya, nilai barang Rp ' . number_format($paket->nilai_barang, 0, ',', '.') : '-' }}</td></tr>
                @if ($paket->tertahan())
                    <tr><td>Peringatan</td><td><span class="lencana s-gagal_kirim">Tertahan {{ $paket->hariTertahan() }} hari di Transit</span></td></tr>
                @endif
                <tr><td>Kurir</td><td>{{ $paket->kurir->kode ?? '-' }}</td></tr>
                <tr><td>Status setor</td><td>{{ $paket->cod ? ($paket->sudahDisetor() ? 'Sudah disetor' : 'Belum disetor') : '-' }}</td></tr>
            </table>
        </div>

        <div class="kartu">
            <h3>Ubah Status</h3>

            @if ($paket->bolehRetur())
                <p class="petunjuk" style="margin:0 0 12px">Paket sudah gagal 2&times;. Pilihan yang berlaku: <b>Retur</b>.</p>
            @endif

            <form method="POST" action="/admin/paket/{{ $paket->id }}/status">
                @csrf
                <div class="kolom">
                    <label class="teks">Status baru</label>
                    <select name="status_baru">
                        @foreach (\App\Models\Paket::STATUS as $kode => $nama)
                            @if ($kode != $paket->status)
                                <option value="{{ $kode }}">{{ $nama }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="kolom">
                    <label class="teks">Catatan</label>
                    <textarea name="catatan" rows="3" placeholder="Catatan"></textarea>
                </div>

                <button class="biru" type="submit">Simpan</button>
            </form>

            @if ($paket->status == 'transit' || ($paket->status == 'gagal_kirim' && $paket->bolehKirimUlang()))
                <hr style="border:0;border-top:1px solid #e8eef8;margin:18px 0">
                <h3>Tugaskan ke Kurir</h3>
                <form method="POST" action="/admin/penugasan">
                    @csrf
                    <input type="hidden" name="paket_id[]" value="{{ $paket->id }}">
                    <div class="kolom">
                        <label class="teks">Pilih kurir</label>
                        <select name="kurir_id">
                            <option value="">Pilih kurir</option>
                            @foreach ($daftarKurir as $k)
                                <option value="{{ $k->id }}" {{ $k->dikirim >= $k->batas ? 'disabled' : '' }}>
                                    {{ $k->kode }} - {{ $k->user->nama }} ({{ $k->dikirim }}/{{ $k->batas }}){{ $k->dikirim >= $k->batas ? ' - penuh' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button class="biru" type="submit">Tugaskan Kurir</button>
                </form>
                <p class="petunjuk">Status paket akan menjadi Dikirim. Untuk menugaskan banyak paket sekaligus, gunakan menu Penugasan Kurir.</p>
            @else
                <p class="petunjuk">Penugasan ke kurir dilakukan saat paket berstatus Transit (atau Gagal Kirim kurang dari 2 kali).</p>
            @endif
        </div>
    </div>

    <h3>Riwayat Status</h3>
    <table>
        <tr><th>Waktu</th><th>Status</th><th>Pelaku</th><th>Catatan</th></tr>
        @foreach ($paket->riwayat as $r)
            <tr>
                <td>{{ $r->waktu->format('d M Y H:i') }}</td>
                <td><span class="lencana s-{{ $r->status_baru }}">{{ \App\Models\Paket::STATUS[$r->status_baru] }}</span></td>
                <td>{{ $r->pelaku_peran }}{{ $r->pelaku ? ' (' . $r->pelaku->username . ')' : '' }}</td>
                <td>{{ $r->catatan }}</td>
            </tr>
        @endforeach
    </table>

    {{-- STRUK: hanya membaca angka yang sudah tersimpan --}}
    <div class="kartu" id="struk" style="max-width:520px">
        <h3>Struk</h3>
        <table class="info">
            <tr><td>No. Resi</td><td>{{ $paket->no_resi }}</td></tr>
            <tr><td>Tanggal</td><td>{{ $paket->tanggal_masuk->format('d-m-Y') }}</td></tr>
            <tr><td>Tarif per kg (saat input)</td><td>Rp {{ number_format($paket->tarif_per_kg_saat_input, 0, ',', '.') }}</td></tr>
            <tr><td>Ongkir</td><td>Rp {{ number_format($paket->ongkir, 0, ',', '.') }}</td></tr>
            <tr><td>Biaya COD</td><td>Rp {{ number_format($paket->biaya_cod, 0, ',', '.') }}</td></tr>
            @if ($paket->asuransi)
                <tr><td>Biaya asuransi</td><td>Rp {{ number_format($paket->biaya_asuransi, 0, ',', '.') }}</td></tr>
            @endif
            <tr><td><b>Total</b></td><td><b>Rp {{ number_format($paket->totalBayar(), 0, ',', '.') }}</b></td></tr>
        </table>
        <p style="margin:14px 0 0"><button class="garis" onclick="window.print()">Cetak Struk</button></p>
    </div>
@endsection
