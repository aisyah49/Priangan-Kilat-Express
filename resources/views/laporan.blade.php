@extends('layout')
@section('judul', 'Laporan')

@section('isi')
    <h2>Laporan</h2>

    <form method="GET" action="/manajer/laporan" class="filter-baris">
        <div>
            <label class="teks">Dari tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}">
        </div>
        <div>
            <label class="teks">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}">
        </div>
        <input type="hidden" name="cod_dari" value="{{ $codDari }}">
        <input type="hidden" name="cod_sampai" value="{{ $codSampai }}">
        <input type="hidden" name="kurir_id" value="{{ $kurirId }}">
        <input type="hidden" name="setor" value="{{ $setor }}">
        <button class="biru" type="submit">Tampilkan</button>
    </form>

    <div class="dua-kolom auto">
        <div>
            <h3>Laporan Pengiriman</h3>
            <table class="otomatis">
                <tr><th>Status</th><th>Jumlah Paket</th></tr>
                @foreach ($pengiriman['baris'] as $b)
                    <tr><td>{{ $b['nama'] }}</td><td>{{ $b['jumlah'] }}</td></tr>
                @endforeach
                <tr><th>Total</th><th>{{ $pengiriman['total'] }}</th></tr>
            </table>
        </div>

        <div>
            <h3>Pendapatan per Zona</h3>
            <table class="otomatis">
                <tr><th>Zona</th><th>Ongkir</th><th>Biaya COD</th><th>Asuransi</th><th>Total</th></tr>
                @foreach ($pendapatan['baris'] as $b)
                    <tr>
                        <td>{{ $b['zona'] }}</td>
                        <td>Rp {{ number_format($b['ongkir'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($b['biaya_cod'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($b['biaya_asuransi'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($b['total'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th>Total</th>
                    <th>Rp {{ number_format($pendapatan['total']['ongkir'], 0, ',', '.') }}</th>
                    <th>Rp {{ number_format($pendapatan['total']['biaya_cod'], 0, ',', '.') }}</th>
                    <th>Rp {{ number_format($pendapatan['total']['biaya_asuransi'], 0, ',', '.') }}</th>
                    <th>Rp {{ number_format($pendapatan['total']['total'], 0, ',', '.') }}</th>
                </tr>
            </table>
        </div>
    </div>

    <h3 id="rekap-cod" style="margin-top:12px">Rekap COD</h3>

    <form method="GET" action="/manajer/laporan" class="filter-baris">
        <input type="hidden" name="dari" value="{{ $dari }}">
        <input type="hidden" name="sampai" value="{{ $sampai }}">
        <div>
            <label class="teks">Terkirim dari</label>
            <input type="date" name="cod_dari" value="{{ $codDari }}">
        </div>
        <div>
            <label class="teks">Sampai tanggal</label>
            <input type="date" name="cod_sampai" value="{{ $codSampai }}">
        </div>
        <div>
            <label class="teks">Kurir</label>
            <select name="kurir_id">
                <option value="">Semua kurir</option>
                @foreach ($daftarKurir as $k)
                    <option value="{{ $k->id }}" {{ $kurirId == $k->id ? 'selected' : '' }}>
                        {{ $k->kode }} - {{ $k->user->nama ?? '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="teks">Status setor</label>
            <select name="setor">
                <option value="">Semua</option>
                <option value="belum" {{ $setor == 'belum' ? 'selected' : '' }}>Belum disetor</option>
                <option value="sudah" {{ $setor == 'sudah' ? 'selected' : '' }}>Sudah disetor</option>
            </select>
        </div>
        <button class="biru" type="submit">Tampilkan</button>
        <a class="tombol-garis" href="/manajer/laporan?dari={{ $dari }}&amp;sampai={{ $sampai }}">Reset</a>
    </form>
    <p class="petunjuk">Rekap COD tidak dipengaruhi periode laporan di atas. Kosongkan tanggal untuk semua paket COD yang sudah terkirim.</p>

    <div class="statistik">
        <div class="stat">
            <div class="label">Paket COD terkirim</div>
            <div class="angka">{{ $totalCod['jumlah'] }}</div>
        </div>
        <div class="stat">
            <div class="label">Belum disetor</div>
            <div class="angka">Rp {{ number_format($totalCod['belum'], 0, ',', '.') }}</div>
        </div>
        <div class="stat">
            <div class="label">Sudah disetor</div>
            <div class="angka">Rp {{ number_format($totalCod['sudah'], 0, ',', '.') }}</div>
        </div>
        <div class="stat">
            <div class="label">Total nilai COD</div>
            <div class="angka">Rp {{ number_format($totalCod['belum'] + $totalCod['sudah'], 0, ',', '.') }}</div>
        </div>
    </div>

    <h3>Rekap COD per Kurir</h3>
    <table class="otomatis" style="min-width:720px">
        <tr>
            <th>Kode Kurir</th>
            <th>Nama</th>
            <th>Jumlah Paket</th>
            <th>Belum Disetor</th>
            <th>Sudah Disetor</th>
            <th>Total</th>
        </tr>
        @foreach ($perKurir as $r)
            <tr>
                <td>{{ $r['kode'] }}</td>
                <td>{{ $r['nama'] }}</td>
                <td>{{ $r['jumlah'] }}</td>
                <td>Rp {{ number_format($r['belum'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($r['sudah'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($r['belum'] + $r['sudah'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
        @if (count($perKurir) == 0)
            <tr><td colspan="6">Tidak ada data COD untuk filter ini.</td></tr>
        @endif
    </table>

    <h3>Rincian Paket COD</h3>
    <table>
        <tr>
            <th>No. Resi</th>
            <th>Kurir</th>
            <th>Tanggal Terkirim</th>
            <th>Nilai COD</th>
            <th>Status Setor</th>
            <th>Tanggal Setor</th>
        </tr>
        @foreach ($paketCod as $p)
            <tr>
                <td>{{ $p->no_resi }}</td>
                <td>{{ $p->kurir->kode ?? '-' }}</td>
                <td>{{ $p->terkirim_pada ? $p->terkirim_pada->format('d M Y') : '-' }}</td>
                <td>Rp {{ number_format($p->nilai_cod, 0, ',', '.') }}</td>
                <td><span class="lencana {{ $p->sudahDisetor() ? 'ok' : 'tunggu' }}">{{ $p->sudahDisetor() ? 'Sudah disetor' : 'Belum disetor' }}</span></td>
                <td>{{ $p->disetor_pada ? $p->disetor_pada->format('d M Y') : '-' }}</td>
            </tr>
        @endforeach
        @if ($paketCod->count() == 0)
            <tr><td colspan="6">Tidak ada paket COD untuk filter ini.</td></tr>
        @endif
    </table>
@endsection
