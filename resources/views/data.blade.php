
@extends('layout')
@section('judul', 'Data Pelanggan & Kurir')

@section('isi')
    {{-- ============ KURIR ============ --}}
    <h2>Data Kurir</h2>
    <table>
        <tr>
            <th>Kode</th>
            <th>Telepon</th>
            <th>Status</th>
            @if ($bolehUbah)
                <th>Aksi</th>
            @endif
        </tr>
        @foreach ($kurir as $k)
            <tr>
                <td>{{ $k->kode }}</td>
                <td>{{ $k->telepon }}</td>
                <td>{{ $k->user->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                @if ($bolehUbah)
                    <td>
                        <a href="/admin/kurir/{{ $k->id }}/ubah">Ubah</a>
                        @if ($k->user->aktif)
                            <form method="POST" action="/admin/kurir/{{ $k->id }}/nonaktifkan" style="display:inline">
                                @csrf
                                <button class="merah" type="submit">Nonaktifkan</button>
                            </form>
                        @else
                            <form method="POST" action="/admin/kurir/{{ $k->id }}/aktifkan" style="display:inline">
                                @csrf
                                <button class="biru" type="submit">Aktifkan</button>
                            </form>
                        @endif
                    </td>
                @endif
            </tr>
        @endforeach
    </table>

    @if ($bolehUbah)
        <div class="kartu">
            <h3>Tambah Kurir</h3>
            <form method="POST" action="/admin/kurir">
                @csrf
                <p>Kode kurir <input type="text" name="kode" placeholder="KUR-06" value="{{ old('kode') }}"></p>
                <p>Telepon <input type="text" name="telepon" value="{{ old('telepon') }}"></p>
                <p>Password sementara <input type="text" name="password_sementara"></p>
                <button class="biru" type="submit">Simpan Kurir</button>
            </form>
        </div>

        <div class="kartu">
            <h3>Reset Password Kurir</h3>
            <form method="POST" action="/admin/reset-password-kurir">
                @csrf
                <p>Kurir
                    <select name="kurir_id">
                        <option value="">-- pilih --</option>
                        @foreach ($kurir as $k)
                            <option value="{{ $k->id }}">{{ $k->kode }}</option>
                        @endforeach
                    </select>
                </p>
                <p>Password sementara baru <input type="text" name="password_sementara"></p>
                <button class="biru" type="submit">Reset</button>
            </form>
        </div>
    @endif

    {{-- ============ PELANGGAN ============ --}}
    <h2>Data Pelanggan</h2>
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
                    <td><a href="/admin/pelanggan/{{ $p->id }}/ubah">Ubah</a></td>
                @endif
            </tr>
        @endforeach
    </table>

    @if ($bolehUbah)
        <div class="kartu">
            <h3>Tambah Pelanggan</h3>
            <form method="POST" action="/admin/pelanggan">
                @csrf
                <p>Nama <input type="text" name="nama" value="{{ old('nama') }}"></p>
                <p>Telepon <input type="text" name="telepon" value="{{ old('telepon') }}"></p>
                <button class="biru" type="submit">Simpan Pelanggan</button>
            </form>
        </div>
    @endif
@endsection