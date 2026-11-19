@extends('layout')
@section('judul', 'Setoran COD')

@section('isi')
    <h2>Setoran COD</h2>

    <form method="POST" action="/admin/setoran-cod">
        @csrf

        <table>
            <tr>
                <th style="width:44px"><input type="checkbox" id="pilih-semua" title="Pilih semua"></th>
                <th>No. Resi</th>
                <th>Kurir</th>
                <th>Tanggal Terkirim</th>
                <th>Nilai COD</th>
                <th>Status Setor</th>
            </tr>
            @foreach ($paket as $p)
                <tr>
                    <td>
                        @if (!$p->sudahDisetor())
                            <input type="checkbox" class="pilih" name="paket_id[]" value="{{ $p->id }}">
                        @endif
                    </td>
                    <td>{{ $p->no_resi }}</td>
                    <td>{{ $p->kurir->kode ?? '-' }}</td>
                    <td>{{ $p->terkirim_pada ? $p->terkirim_pada->format('d M Y') : '-' }}</td>
                    <td>Rp {{ number_format($p->nilai_cod, 0, ',', '.') }}</td>
                    <td><span class="lencana {{ $p->sudahDisetor() ? 'ok' : 'tunggu' }}">{{ $p->sudahDisetor() ? 'Sudah disetor' : 'Belum disetor' }}</span></td>
                </tr>
            @endforeach
            @if ($paket->count() == 0)
                <tr><td colspan="6">Belum ada paket COD yang terkirim.</td></tr>
            @endif
        </table>

        <button class="biru" type="submit">Catat Setoran</button>
    </form>

    <script>
        document.getElementById('pilih-semua').addEventListener('change', function () {
            var kotak = document.querySelectorAll('.pilih');
            for (var i = 0; i < kotak.length; i++) { kotak[i].checked = this.checked; }
        });
    </script>
@endsection
