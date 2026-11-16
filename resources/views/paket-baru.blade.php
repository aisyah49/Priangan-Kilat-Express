
@extends('layout')
@section('judul', 'Input Paket')

@section('isi')
    <h2>Input Paket</h2>

    <form method="POST" action="/admin/paket">
        @csrf

        <div class="kartu">
            <h3>Pengirim</h3>

            <select name="pelanggan_id">
                <option value="">-- pilih pelanggan --</option>
                @foreach ($pelanggan as $p)
                    <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }} ({{ $p->telepon }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="kartu">
            <h3>Data Penerima</h3>

            <p>
                Nama penerima
                <input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}">
            </p>

            <p>
                Telepon penerima
                <input type="text" name="telepon_penerima" value="{{ old('telepon_penerima') }}">
            </p>

            <p>
                Alamat penerima
                <input type="text" name="alamat_penerima" size="50" value="{{ old('alamat_penerima') }}">
            </p>

            <p>
                Kota tujuan
                <input type="text" name="kota_tujuan" list="kota" value="{{ old('kota_tujuan') }}">

                <datalist id="kota">
                    @foreach ($daftarKota as $k)
                        <option value="{{ $k }}">
                    @endforeach
                </datalist>

                <button class="biru" type="submit" formaction="/admin/paket/cek-zona">
                    Cek Zona &amp; Wilayah
                </button>
            </p>

            @if (session('zona_info'))
                <p>{{ session('zona_info') }}</p>
            @endif

            <p>
                <label>
                    <input type="checkbox" name="zona_manual" value="1" {{ old('zona_manual') == '1' ? 'checked' : '' }}>
                    Isi zona manual
                </label>

                <select name="zona">
                    <option value="">-- zona --</option>
                    <option value="1" {{ old('zona') == '1' ? 'selected' : '' }}>Zona 1</option>
                    <option value="2" {{ old('zona') == '2' ? 'selected' : '' }}>Zona 2</option>
                    <option value="3" {{ old('zona') == '3' ? 'selected' : '' }}>Zona 3</option>
                </select>

                <small>(Centang jika ingin menentukan zona secara manual)</small>
            </p>
        </div>

        <div class="kartu">
            <h3>Data Paket</h3>

            <p>
                Berat aktual (kg)
                <input type="text" name="berat_aktual" value="{{ old('berat_aktual') }}">
            </p>

            <p>
                Dimensi (cm, boleh kosong):
                P <input type="text" name="panjang" size="5" value="{{ old('panjang') }}">
                L <input type="text" name="lebar" size="5" value="{{ old('lebar') }}">
                T <input type="text" name="tinggi" size="5" value="{{ old('tinggi') }}">
            </p>

            <p>
                Layanan
                <select name="layanan">
                    <option value="reguler" {{ old('layanan') == 'reguler' ? 'selected' : '' }}>Reguler</option>
                    <option value="express" {{ old('layanan') == 'express' ? 'selected' : '' }}>Express</option>
                </select>
            </p>

            <p>
                <label>
                    <input type="checkbox" name="cod" value="1" {{ old('cod') == '1' ? 'checked' : '' }}>
                    Paket COD
                </label>

                Nilai COD (Rp)
                <input type="text" name="nilai_cod" value="{{ old('nilai_cod') }}">
            </p>

            <p>
                <label>
                    <input type="checkbox" name="asuransi" value="1" {{ old('asuransi') == '1' ? 'checked' : '' }}>
                    Pakai asuransi
                </label>

                Nilai barang (Rp)
                <input type="text" name="nilai_barang" value="{{ old('nilai_barang') }}">
            </p>
        </div>

        @if (session('ringkasan'))
            @php
                $r = session('ringkasan');
                $h = $r['hasil'];
            @endphp

            <div class="kartu">
                <h3>Ringkasan Biaya</h3>

                <table>
                    <tr>
                        <td>Berat aktual</td>
                        <td>{{ old('berat_aktual') }} kg</td>
                    </tr>
                    <tr>
                        <td>Berat volumetrik</td>
                        <td>{{ $h['berat_volumetrik'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Berat dipakai (dibulatkan)</td>
                        <td>{{ $h['berat_tertagih'] }} kg</td>
                    </tr>
                    <tr>
                        <td>Zona</td>
                        <td>
                            Zona {{ $r['zona'] }}
                            {{ $r['manual'] ? '(manual)' : '(otomatis)' }}
                        </td>
                    </tr>
                    <tr>
                        <td>Tarif per kg</td>
                        <td>Rp {{ number_format($r['tarif'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Ongkir</td>
                        <td>Rp {{ number_format($h['ongkir'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Biaya COD</td>
                        <td>Rp {{ number_format($h['biaya_cod'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Biaya asuransi</td>
                        <td>Rp {{ number_format($h['biaya_asuransi'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total dibayar pengirim</th>
                        <th>Rp {{ number_format($h['total'], 0, ',', '.') }}</th>
                    </tr>
                </table>
            </div>
        @endif

        <button class="biru" type="submit" formaction="/admin/paket/hitung">
            Hitung Biaya
        </button>

        <button class="biru" type="submit">
            Simpan Paket
        </button>
    </form>
@endsection
