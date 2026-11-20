@extends('layout')
@section('judul', 'Rekap COD')

@section('isi')
    <style>
        table.lap { width: 100%; min-width: 0; margin-bottom: 8px; }
        table.lap th.kanan, table.lap td.kanan { text-align: right; }
        table.lap tr.total td { background: #eef3fb; font-weight: bold; border-top: 2px solid #dbe4f3; }
        table.lap tr.total:hover td { background: #eef3fb; }
        .lap-stat { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 26px; }
        .lap-stat .stat { display: flex; flex-direction: column; justify-content: center; min-height: 104px; padding: 16px 20px; }
        .lap-stat .stat .label { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; font-weight: bold; }
        .lap-stat .stat .angka { font-size: 22px; margin: 6px 0 2px; }
        @media (max-width: 1000px) { .lap-stat { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 520px)  { .lap-stat { grid-template-columns: 1fr; } }
    </style>


    <p class="petunjuk" style="margin:0 0 14px;font-size:14px">Semua paket COD berstatus Terkirim sampai hari ini (tidak dibatasi periode).</p>

    <table class="lap">
        <tr>
            <th>Kurir</th>
            <th>Status</th>
            <th class="kanan">Belum Disetor</th>
            <th class="kanan">Sudah Disetor</th>
        </tr>
        @foreach ($rekap['baris'] as $r)
            <tr>
                <td>{{ $r['kode'] }} &middot; {{ $r['nama'] }}</td>
                <td>{{ $r['aktif'] ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="kanan" style="{{ $r['belum'] > 0 ? 'color:#b45309;font-weight:bold' : 'font-weight:bold' }}">Rp{{ number_format($r['belum'], 0, ',', '.') }}</td>
                <td class="kanan">Rp{{ number_format($r['sudah'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr class="total">
            <td colspan="2">Total</td>
            <td class="kanan">Rp{{ number_format($rekap['total']['belum'], 0, ',', '.') }}</td>
            <td class="kanan">Rp{{ number_format($rekap['total']['sudah'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <h3 id="rincian" style="margin-top:28px">Rincian Paket COD</h3>

    <form method="GET" action="/manajer/laporan/cod#rincian" class="filter-baris">
        <div>
            <label class="teks">Kurir</label>
            <select name="kurir_id">
                <option value="">Semua kurir</option>
                @foreach ($daftarKurir as $k)
                    <option value="{{ $k->id }}" {{ $kurirId == $k->id ? 'selected' : '' }}>{{ $k->kode }} - {{ $k->user->nama ?? '' }}</option>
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
        <a class="tombol-garis" href="/manajer/laporan/cod#rincian">Reset</a>
    </form>

    <table>
        <tr>
            <th>No. Resi</th>
            <th>Kurir</th>
            <th>Tanggal Terkirim</th>
            <th class="kanan">Nilai COD</th>
            <th>Status Setor</th>
            <th>Tanggal Setor</th>
        </tr>
        @foreach ($paketCod as $p)
            <tr>
                <td>{{ $p->no_resi }}</td>
                <td>{{ $p->kurir->kode ?? '-' }}</td>
                <td>{{ $p->terkirim_pada ? $p->terkirim_pada->format('d M Y') : '-' }}</td>
                <td class="kanan">Rp{{ number_format($p->nilai_cod, 0, ',', '.') }}</td>
                <td>
                    <span class="lencana {{ $p->sudahDisetor() ? 'ok' : 'tunggu' }}">{{ $p->sudahDisetor() ? 'Sudah disetor' : 'Belum disetor' }}</span>
                </td>
                <td>{{ $p->disetor_pada ? $p->disetor_pada->format('d M Y') : '-' }}</td>
            </tr>
        @endforeach
        @if ($paketCod->count() == 0)
            <tr><td colspan="6">Tidak ada paket COD untuk filter ini.</td></tr>
        @endif
    </table>
@endsection
