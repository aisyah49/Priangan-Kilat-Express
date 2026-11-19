@extends('layout')
@section('judul', 'Data Pelanggan')

@section('isi')
    <h2>Data Pelanggan</h2>

    @if ($bolehUbah)
        <div class="tab-baris">
            <span></span>
            <a class="tombol" href="/admin/pelanggan/baru">+ Tambah Pelanggan</a>
        </div>
    @endif

    <table>
        <tr>
            <th>Nama</th>
            <th>Telepon</th>
            @if ($bolehUbah)
                <th>Aksi</th>
            @endif
        </tr>

        @foreach ($pelanggan as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->telepon }}</td>
                @if ($bolehUbah)
                    <td class="aksi"><a href="/admin/pelanggan/{{ $p->id }}/ubah">Ubah</a></td>
                @endif
            </tr>
        @endforeach
    </table>
@endsection