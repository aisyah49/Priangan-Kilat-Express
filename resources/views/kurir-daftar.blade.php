@extends('layout')
@section('judul', 'Data Kurir')

@section('isi')
    <h2>Data Kurir</h2>

    <table>
        <tr>
            <th>Kode Kurir</th>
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
                <td><span class="lencana {{ $k->user->aktif ? 'ok' : 'mati' }}">{{ $k->user->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>

                @if ($bolehUbah)
                    <td class="aksi">
                        <a href="/admin/kurir/{{ $k->id }}/ubah">Ubah</a>

                        @if ($k->user->aktif)
                            <form method="POST" action="/admin/kurir/{{ $k->id }}/nonaktifkan">
                                @csrf
                                <button class="link" type="submit">Nonaktifkan</button>
                            </form>
                        @else
                            <form method="POST" action="/admin/kurir/{{ $k->id }}/aktifkan">
                                @csrf
                                <button class="link" type="submit">Aktifkan</button>
                            </form>
                        @endif

                        <a href="#reset-password" onclick="document.getElementById('reset-kurir').value='{{ $k->id }}'">Reset Password</a>
                    </td>
                @endif
            </tr>
        @endforeach
    </table>

    @if ($bolehUbah)
        <div class="dua-kolom">
            <div class="kartu">
                <h3>Tambah Kurir</h3>

                <form method="POST" action="/admin/kurir">
                    @csrf
                    <div class="baris">
                        <div class="kolom">
                            <label class="teks">Kode kurir</label>
                            <input type="text" name="kode" placeholder="KUR-06" value="{{ old('kode') }}">
                        </div>
                        <div class="kolom">
                            <label class="teks">Telepon</label>
                            <input type="text" name="telepon" placeholder="08xxxxxxxxxx" value="{{ old('telepon') }}">
                        </div>
                    </div>

                    <div class="kolom">
                        <label class="teks">Nama</label>
                        <input type="text" name="nama" placeholder="Nama lengkap" value="{{ old('nama') }}">
                    </div>

                    <div class="kolom">
                        <label class="teks">Password sementara</label>
                        <input type="password" name="password_sementara" placeholder="Minimal 8 karakter">
                    </div>

                    <button class="biru" type="submit">Simpan</button>
                </form>
            </div>

            <div class="kartu" id="reset-password">
                <h3>Reset Password Kurir</h3>

                <form method="POST" action="/admin/kurir/reset-password">
                    @csrf
                    <div class="kolom">
                        <label class="teks">Kode kurir</label>
                        <select name="kurir_id" id="reset-kurir">
                            <option value="">Pilih kurir</option>
                            @foreach ($kurir as $k)
                                <option value="{{ $k->id }}">{{ $k->kode }} - {{ $k->user->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kolom">
                        <label class="teks">Password sementara</label>
                        <input type="password" name="password_sementara" placeholder="Minimal 8 karakter">
                    </div>

                    <button class="biru" type="submit">Simpan</button>
                </form>
            </div>
        </div>

        <div class="catatan">Kurir yang masih membawa paket Dikirim tidak dapat dinonaktifkan.</div>
    @endif
@endsection
