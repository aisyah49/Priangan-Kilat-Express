@extends('layout')
@section('judul', 'Laporan')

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


    <form method="GET" action="/manajer/laporan" class="filter-baris">
        <div>
            <label class="teks">Dari tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}">
        </div>
        <div>
            <label class="teks">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}">
        </div>
        <button class="biru" type="submit">Tampilkan</button>
    </form>
    <p class="petunjuk" style="margin:-6px 0 18px">Berdasarkan tanggal paket masuk.</p>

    @php $t = $pendapatan['total']; @endphp
    <div class="lap-stat">
        <div class="stat">
            <div class="label">Total paket</div>
            <div class="angka">{{ $pengiriman['total'] }}</div>
        </div>
        <div class="stat">
            <div class="label">Pendapatan</div>
            <div class="angka">Rp {{ number_format($t['total'], 0, ',', '.') }}</div>
        </div>
        <div class="stat">
            <div class="label">Biaya kirim (modal)</div>
            <div class="angka">Rp {{ number_format($t['biaya_kirim'], 0, ',', '.') }}</div>
        </div>
        <div class="stat">
            <div class="label">Keuntungan</div>
            <div class="angka" style="color:{{ $t['untung'] >= 0 ? '#166534' : '#991b1b' }}">Rp {{ number_format($t['untung'], 0, ',', '.') }}</div>
            <small>Margin {{ $t['margin'] }}%</small>
        </div>
    </div>

    <h3>Laporan Pengiriman</h3>
    <table class="lap">
        <tr><th style="text-align:center">Status</th><th style="text-align:center">Jumlah Paket</th></tr>
        @foreach ($pengiriman['baris'] as $b)
            <tr>
                <td style="text-align:center">{{ $b['nama'] }}</td>
                <td style="text-align:center">{{ $b['jumlah'] }}</td>
            </tr>
        @endforeach
        <tr class="total"><td style="text-align:center">Total</td><td style="text-align:center">{{ $pengiriman['total'] }}</td></tr>
    </table>

    <h3 style="margin-top:28px">Tarif per Zona</h3>
    <table class="lap">
        <tr>
            <th>Zona</th>
            <th>Wilayah</th>
            <th class="kanan">Tarif per kg</th>
            <th class="kanan">Modal per kg</th>
            <th class="kanan">Laba per kg</th>
        </tr>
        @foreach ($tarifZona as $z)
            <tr>
                <td>{{ $z->zona }}</td>
                <td>{{ $z->nama_zona }}</td>
                <td class="kanan">Rp {{ number_format($z->tarif_per_kg, 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($z->modal_per_kg, 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($z->tarif_per_kg - $z->modal_per_kg, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <p class="petunjuk">Tarif dan modal diubah di menu <a href="/manajer/tarif">Tarif Zona</a>. Modal = perkiraan biaya pengiriman per kg yang dikeluarkan perusahaan.</p>

    <h3 style="margin-top:28px">Pendapatan dan Keuntungan per Zona</h3>
    <table class="lap">
        <tr>
            <th>Zona</th>
            <th class="kanan">Paket</th>
            <th class="kanan">Berat</th>
            <th class="kanan">Ongkir</th>
            <th class="kanan">Biaya COD</th>
            <th class="kanan">Asuransi</th>
            <th class="kanan">Pendapatan</th>
            <th class="kanan">Biaya Kirim</th>
            <th class="kanan">Keuntungan</th>
            <th class="kanan">Margin</th>
        </tr>
        @foreach ($pendapatan['baris'] as $b)
            <tr>
                <td>{{ $b['zona'] }}</td>
                <td class="kanan">{{ $b['jumlah'] }}</td>
                <td class="kanan">{{ $b['berat'] + 0 }} kg</td>
                <td class="kanan">Rp {{ number_format($b['ongkir'], 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($b['biaya_cod'], 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($b['biaya_asuransi'], 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($b['total'], 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($b['biaya_kirim'], 0, ',', '.') }}</td>
                <td class="kanan" style="font-weight:bold">Rp {{ number_format($b['untung'], 0, ',', '.') }}</td>
                <td class="kanan">{{ $b['margin'] }}%</td>
            </tr>
        @endforeach
        @if (count($pendapatan['baris']) == 0)
            <tr><td colspan="10">Tidak ada paket pada periode ini.</td></tr>
        @endif
        <tr class="total">
            <td>Total</td>
            <td class="kanan">{{ $t['jumlah'] }}</td>
            <td class="kanan">{{ $t['berat'] + 0 }} kg</td>
            <td class="kanan">Rp {{ number_format($t['ongkir'], 0, ',', '.') }}</td>
            <td class="kanan">Rp {{ number_format($t['biaya_cod'], 0, ',', '.') }}</td>
            <td class="kanan">Rp {{ number_format($t['biaya_asuransi'], 0, ',', '.') }}</td>
            <td class="kanan">Rp {{ number_format($t['total'], 0, ',', '.') }}</td>
            <td class="kanan">Rp {{ number_format($t['biaya_kirim'], 0, ',', '.') }}</td>
            <td class="kanan">Rp {{ number_format($t['untung'], 0, ',', '.') }}</td>
            <td class="kanan">{{ $t['margin'] }}%</td>
        </tr>
    </table>
    <p class="petunjuk">Keuntungan = Pendapatan (ongkir + biaya COD + asuransi) - Biaya Kirim (berat ditagih x modal per kg zona).</p>
@endsection
