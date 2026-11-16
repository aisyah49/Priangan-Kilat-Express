
@extends('layout')
@section('judul', 'Data Kurir')

@section('isi')
    <h2>Data Kurir</h2>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Status</th>
            @if ($bolehUbah)
                <th>Aksi</th>
            @endif
        </tr>

        @foreach ($kurir as $k)
            <tr>
                <td>{{ $k->kode }}</td>
                <td>{{ $k->user->nama }}</td>
                <td>{{ $k->telepon }}</td>
                <td>{{ $k->user->aktif ? 'Aktif' : 'Nonaktif' }}</td>

                @if ($bolehUbah)
                    <td>
                        <a href="/admin/kurir/{{ $k->id }}/ubah">Ubah</a>

                        @if ($k->user->aktif)
                            <form method="POST"
                                action="/admin/kurir/{{ $k->id }}/nonaktifkan"
                                style="display:inline">
                                @csrf
                                <button class="merah" type="submit">
                                    Nonaktifkan
                                </button>
                            </form>
                        @else
                            <form method="POST"
                                action="/admin/kurir/{{ $k->id }}/aktifkan"
                                style="display:inline">
                                @csrf
                                <button class="biru" type="submit">
                                    Aktifkan
                                </button>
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

                <p>
                    Kode kurir
                    <input type="text" name="kode"
                        placeholder="KUR-06"
                        value="{{ old('kode') }}">
                </p>

                <p>
                    Nama
                    <input type="text" name="nama"
                        value="{{ old('nama') }}">
                </p>

                <p>
                    Telepon
                    <input type="text" name="telepon"
                        value="{{ old('telepon') }}">
                </p>

                <p>
                    Password sementara
                    <input type="password" name="password_sementara">
                </p>

                <button class="biru" type="submit">
                    Simpan Kurir
                </button>
            </form>
        </div>

        <div class="kartu">
            <h3>Reset Password Kurir</h3>

            <form method="POST" action="/admin/kurir/reset-password">
                @csrf

                <p>
                    Kurir
                    <select name="kurir_id">
                        <option value="">-- pilih --</option>

                        @foreach ($kurir as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->kode }} - {{ $k->user->nama }}
                            </option>
                        @endforeach
                    </select>
                </p>

                <p>
                    Password sementara baru
                    <input type="password" name="password_sementara">
                </p>

                <button class="biru" type="submit">
                    Reset
                </button>
            </form>
        </div>
    @endif
@endsection
