@extends('layout')
@section('judul', 'Penugasan Kurir')

@section('isi')
    @php
        // Jumlah paket Dikirim tiap kurir. Dipakai bila controller belum mengirimnya.
        foreach ($kurir as $k) {
            $k->dikirim = $k->dikirim ?? $k->jumlahDikirim();
            $k->batas   = $k->batas ?? ($k->batas_paket ?: 20);
        }
    @endphp

    <style>
        .grid-kurir { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; }
        .chip-kurir { border: 1.5px solid var(--biru-garis); border-radius: 10px; padding: 10px 12px; background: #fff; }
        .chip-kurir .atas { display: flex; justify-content: space-between; align-items: baseline; font-weight: bold; }
        .chip-kurir .batang { height: 8px; border-radius: 99px; background: var(--biru-muda); border: 1px solid var(--biru-garis); margin: 8px 0 6px; overflow: hidden; }
        .chip-kurir .isi-batang { height: 100%; background: var(--biru); }
        .chip-kurir small { color: var(--abu); }

        .chip-kurir.penuh { border-color: var(--merah); background: #fef2f2; }
        .chip-kurir.penuh .isi-batang { background: var(--merah); }
        .chip-kurir.penuh .atas, .chip-kurir.penuh small { color: var(--merah); font-weight: bold; }
        .chip-kurir.nonaktif { opacity: .55; }

        #info-kurir { margin: 10px 0 0; font-size: 13px; color: var(--abu); min-height: 18px; }
        #info-kurir.merah { color: var(--merah); font-weight: bold; }
        #info-kurir.biru { color: var(--biru-tua); }
        button:disabled { opacity: .45; cursor: not-allowed; }
    </style>

    <h2>Penugasan ke Kurir</h2>

    {{-- Form kosong untuk filter kota; dipakai lewat atribut form="form-filter" --}}
    <form id="form-filter" method="GET" action="/admin/penugasan"></form>

    <form method="POST" action="/admin/penugasan">
        @csrf

        {{-- ===== 1. Pilih kurir ===== --}}
        <div class="kartu" style="max-width:640px">
            <h3>Pilih kurir</h3>
            <div class="baris">
                <div class="kolom">
                    <label class="teks">Kurir</label>
                    <select name="kurir_id" id="pilih-kurir">
                        <option value="">Pilih kurir</option>
                        @foreach ($kurir as $k)
                            @php $tidakBisa = !$k->user->aktif || $k->dikirim >= $k->batas; @endphp
                            <option value="{{ $k->id }}" {{ $tidakBisa ? 'disabled' : '' }}>
                                {{ $k->kode }} · {{ $k->dikirim }}/{{ $k->batas }} paket
                                @if (!$k->user->aktif) · Nonaktif
                                @elseif ($k->dikirim >= $k->batas) · MAKSIMAL
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="kolom" style="flex:0 0 auto;min-width:0">
                    <button class="biru" type="submit" id="tombol-tugaskan">Tugaskan</button>
                </div>
            </div>
            <p id="info-kurir">Pilih kurir untuk melihat jumlah paket yang sedang dibawa.</p>
        </div>

        <div class="catatan" style="margin:0 0 18px">
            Setiap kurir maksimal membawa 20 paket berstatus Dikirim. Kurir yang sudah maksimal atau nonaktif tidak bisa dipilih.
        </div>

        {{-- ===== 2. Status kurir, dalam satu kotak, tepat di atas "Pilih paket" ===== --}}
        <div class="kartu">
            <h3>Status Kurir</h3>
            <div class="grid-kurir">
                @foreach ($kurir as $k)
                    @php
                        $penuh  = $k->dikirim >= $k->batas;
                        $persen = min(100, round($k->dikirim / $k->batas * 100));
                    @endphp
                    <div class="chip-kurir {{ $penuh ? 'penuh' : '' }} {{ $k->user->aktif ? '' : 'nonaktif' }}">
                        <div class="atas">
                            <span>{{ $k->kode }}</span>
                            <span>{{ $k->dikirim }}/{{ $k->batas }}</span>
                        </div>
                        <div class="batang"><div class="isi-batang" style="width: {{ $persen }}%"></div></div>
                        <small>
                            @if (!$k->user->aktif)
                                Nonaktif
                            @elseif ($k->dikirim > $k->batas)
                                Melebihi batas ({{ $k->dikirim - $k->batas }} paket)
                            @elseif ($penuh)
                                Sudah maksimal
                            @else
                                Sisa {{ $k->batas - $k->dikirim }} paket
                            @endif
                        </small>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ===== 3. Pilih paket ===== --}}
        <div class="tab-baris">
            <h3 style="margin:0">Pilih paket (status Transit atau Gagal Kirim)</h3>
            <div style="display:flex;align-items:center;gap:10px">
                <label class="teks" style="margin:0">Filter kota</label>
                <select name="kota" form="form-filter" onchange="document.getElementById('form-filter').submit()">
                    <option value="">Semua kota</option>
                    @foreach ($daftarKota as $kota)
                        <option value="{{ $kota }}" {{ request('kota') == $kota ? 'selected' : '' }}>{{ $kota }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <table>
            <tr>
                <th style="width:44px"></th>
                <th>No. Resi</th>
                <th>Penerima</th>
                <th>No. Telepon Penerima</th>
                <th>Kota</th>
                <th>Status</th>
                <th>Gagal</th>
            </tr>
            @foreach ($paket as $p)
                <tr>
                    <td><input type="checkbox" class="pilih-paket" name="paket_id[]" value="{{ $p->id }}"></td>
                    <td>{{ $p->no_resi }}</td>
                    <td>{{ $p->nama_penerima }}</td>
                    <td>{{ $p->telepon_penerima }}</td>
                    <td>{{ $p->kota_tujuan }}</td>
                    <td>
                        <span class="lencana s-{{ $p->status }}">{{ $p->status() }}</span>
                        @if ($p->tertahan())
                            <br><span class="lencana s-gagal_kirim" style="margin-top:4px">Tertahan {{ $p->hariTertahan() }} hari</span>
                        @endif
                    </td>
                    <td>{{ $p->jumlah_gagal_kirim }}&times;</td>
                </tr>
            @endforeach
            @if ($paket->count() == 0)
                <tr><td colspan="7">Tidak ada paket yang siap ditugaskan.</td></tr>
            @endif
        </table>
    </form>

    <script>
        var dataKurir = @json($kurir->mapWithKeys(fn ($k) => [$k->id => ['kode' => $k->kode, 'dikirim' => $k->dikirim, 'batas' => $k->batas]]));

        var pilihKurir = document.getElementById('pilih-kurir');
        var tombol     = document.getElementById('tombol-tugaskan');
        var info       = document.getElementById('info-kurir');
        var kotakPaket = document.querySelectorAll('.pilih-paket');

        function perbarui() {
            var k = dataKurir[pilihKurir.value];
            var dipilih = 0;
            for (var i = 0; i < kotakPaket.length; i++) {
                if (kotakPaket[i].checked) { dipilih++; }
            }

            info.className = '';

            if (!k) {
                info.textContent = 'Pilih kurir untuk melihat jumlah paket yang sedang dibawa.';
                tombol.disabled = true;
                return;
            }

            var sisa = k.batas - k.dikirim;

            if (sisa <= 0) {
                info.className = 'merah';
                info.textContent = 'Kurir ' + k.kode + ' sudah maksimal (' + k.dikirim + '/' + k.batas + ' paket Dikirim). Pilih kurir lain.';
                tombol.disabled = true;
            } else if (dipilih > sisa) {
                info.className = 'merah';
                info.textContent = k.kode + ' hanya bisa menerima ' + sisa + ' paket lagi (' + k.dikirim + '/' + k.batas + '). Anda memilih ' + dipilih + ' paket, kurangi pilihan.';
                tombol.disabled = true;
            } else {
                info.className = 'biru';
                info.textContent = k.kode + ' membawa ' + k.dikirim + ' dari ' + k.batas + ' paket. Sisa kapasitas ' + sisa + ' paket.'
                    + (dipilih > 0 ? ' Setelah penugasan: ' + (k.dikirim + dipilih) + '/' + k.batas + '.' : '');
                tombol.disabled = (dipilih == 0);
            }
        }

        pilihKurir.addEventListener('change', perbarui);
        for (var i = 0; i < kotakPaket.length; i++) {
            kotakPaket[i].addEventListener('change', perbarui);
        }
        perbarui();
    </script>
@endsection