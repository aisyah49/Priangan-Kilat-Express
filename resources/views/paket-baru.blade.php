@extends('layout')
@section('judul', 'Input Paket')
@section('pesan-sendiri', '1')

@section('isi')
    <h2>Input Paket</h2>

    <form method="POST" action="/admin/paket">
        @csrf

        <div class="paket-grid">
            <div>
                <h3 class="judul-bagian" style="margin-top:0">Data Pengirim</h3>
                <div class="kolom">
                    <label class="teks">Pengirim (pelanggan)</label>
                    <div class="baris atas" style="align-items:center; gap:10px; flex-wrap:wrap">
                        <select name="pelanggan_id" style="flex:1; min-width:260px; max-width:420px">
                            <option value="">Pilih pelanggan</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} ({{ $p->telepon }})
                                </option>
                            @endforeach
                        </select>
                        <a class="tombol" href="/admin/pelanggan/baru" target="_blank">+ Pelanggan Baru</a>
                        <a class="tombol-garis" href="/admin/pelanggan" target="_blank">Data Pelanggan</a>
                    </div>
                    <p class="petunjuk">Pelanggan baru dibuka di tab baru. Setelah disimpan, kembali ke sini lalu muat ulang halaman (F5) agar namanya muncul di pilihan.</p>
                </div>

                <h3 class="judul-bagian">Data Penerima</h3>
                <div class="baris">
                    <div class="kolom">
                        <label class="teks">Nama penerima</label>
                        <input type="text" name="nama_penerima" placeholder="Nama lengkap" value="{{ old('nama_penerima') }}">
                    </div>
                    <div class="kolom">
                        <label class="teks">Telepon penerima</label>
                        <input type="text" name="telepon_penerima" placeholder="08xxxxxxxxxx" value="{{ old('telepon_penerima') }}">
                    </div>
                </div>

                <div class="kolom">
                    <label class="teks">Alamat penerima</label>
                    <input type="text" name="alamat_penerima" placeholder="Alamat lengkap" value="{{ old('alamat_penerima') }}">
                </div>

                <div class="baris atas">
                    <div class="kolom">
                        <label class="teks">Kota tujuan</label>
                        <input type="text" name="kota_tujuan" list="kota" placeholder="Pilih / ketik kota" value="{{ old('kota_tujuan') }}">
                        <datalist id="kota">
                            @foreach ($daftarKota as $k)
                                <option value="{{ $k }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="kolom">
                        <label class="teks">Zona</label>
                        <select name="zona">
                            <option value="">Otomatis</option>
                            @foreach ($tarifZona as $t)
                                <option value="{{ $t->zona }}" {{ old('zona') == $t->zona ? 'selected' : '' }}>
                                    Zona {{ $t->zona }} - {{ $t->nama_zona }} (Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}/kg)
                                </option>
                            @endforeach
                        </select>
                        <label class="cek" style="margin:8px 0 0">
                            <input type="checkbox" name="zona_manual" value="1" {{ old('zona_manual') == '1' ? 'checked' : '' }}>
                            Isi zona manual
                        </label>
                    </div>
                </div>

                <div style="margin:-4px 0 6px">
                    <button class="garis" type="submit" formaction="/admin/paket/cek-zona">Cek Zona &amp; Wilayah</button>
                    @if (session('zona_info'))
                        <strong style="margin-left:12px">{{ session('zona_info') }}</strong>
                    @endif
                    <p class="petunjuk">Klik Cek Zona untuk mengisi zona otomatis. Bila kota di luar zona, centang &quot;Isi zona manual&quot; lalu pilih zona.</p>
                </div>

                <h3 class="judul-bagian">Data Barang</h3>
                <div class="baris atas">
                    <div class="kolom" style="max-width:260px">
                        <label class="teks">Berat (kg)</label>
                        <input type="text" name="berat_aktual" placeholder="0" value="{{ old('berat_aktual') }}">
                    </div>
                    <div class="kolom">
                        <label class="teks">Layanan</label>
                        <select name="layanan">
                            <option value="reguler" {{ old('layanan') == 'reguler' ? 'selected' : '' }}>Reguler</option>
                            <option value="express" {{ old('layanan') == 'express' ? 'selected' : '' }}>Express</option>
                        </select>
                    </div>
                </div>

                <div class="baris atas">
                    <div class="kolom">
                        <label class="teks">Panjang (cm)</label>
                        <input type="text" name="panjang" placeholder="Boleh kosong" value="{{ old('panjang') }}">
                    </div>
                    <div class="kolom">
                        <label class="teks">Lebar (cm)</label>
                        <input type="text" name="lebar" placeholder="Boleh kosong" value="{{ old('lebar') }}">
                    </div>
                    <div class="kolom">
                        <label class="teks">Tinggi (cm)</label>
                        <input type="text" name="tinggi" placeholder="Boleh kosong" value="{{ old('tinggi') }}">
                    </div>
                </div>
                <p class="petunjuk">Ukuran dipakai untuk berat volumetrik (p x l x t / 6000). Bila lebih besar dari berat aktual, itu yang ditagih.</p>

                <div class="baris atas">
                    <div class="kolom">
                        <label class="cek">
                            <input type="checkbox" name="cod" value="1" {{ old('cod') == '1' ? 'checked' : '' }}>
                            Paket COD
                        </label>
                        <div id="kotak-cod" style="{{ old('cod') == '1' ? '' : 'display:none' }}">
                            <label class="teks">Nilai COD (Rp)</label>
                            <input type="text" name="nilai_cod" placeholder="0" value="{{ old('nilai_cod') }}">
                        </div>
                    </div>
                    <div class="kolom">
                        <label class="cek">
                            <input type="checkbox" name="asuransi" value="1" {{ old('asuransi') == '1' ? 'checked' : '' }}>
                            Pakai asuransi (0,5% dari nilai barang)
                        </label>
                        <div id="kotak-asuransi" style="{{ old('asuransi') == '1' ? '' : 'display:none' }}">
                            <label class="teks">Nilai barang (Rp)</label>
                            <input type="text" name="nilai_barang" placeholder="0" value="{{ old('nilai_barang') }}">
                        </div>
                    </div>
                </div>

                <button class="biru" type="submit" style="margin-top:8px">Simpan</button>
            </div>

            <div class="panel-ringkasan">
                <div class="kartu" style="margin-bottom:16px">
                    <h3 style="padding-bottom:12px;border-bottom:2px solid var(--biru-tua)">Ringkasan Biaya</h3>

                    <table>
                        <tr><td>Berat aktual</td><td id="r-aktual">0 kg</td></tr>
                        <tr><td>Berat volumetrik</td><td id="r-volum">-</td></tr>
                        <tr><td>Berat dipakai (dibulatkan)</td><td id="r-dipakai">0 kg</td></tr>
                        <tr><td>Zona</td><td id="r-zona">-</td></tr>
                        <tr><td>Tarif per kg</td><td id="r-tarif">Rp0</td></tr>
                        <tr><td>Ongkir</td><td id="r-ongkir">Rp0</td></tr>
                        <tr><td>Biaya COD</td><td id="r-cod">Rp0</td></tr>
                        <tr><td>Biaya asuransi</td><td id="r-asuransi">Rp0</td></tr>
                        <tr class="total"><td>Total dibayar pengirim</td><td id="r-total">Rp0</td></tr>
                    </table>

                    <p class="petunjuk" id="ringkas-pesan">Isi zona dan berat untuk melihat perkiraan biaya.</p>
                    <p class="petunjuk">Angka di layar adalah perkiraan. Angka resmi dihitung ulang oleh server saat paket disimpan.</p>
                </div>

                @if (session('error'))
                    <div class="error">{{ session('error') }}</div>
                @endif
                @if (session('sukses'))
                    <div class="sukses">{{ session('sukses') }}</div>
                @endif
            </div>
        </div>
    </form>

    <script>
        var tarifZona = @json($tarifZona->keyBy('zona')->map(fn ($z) => ['nama' => $z->nama_zona, 'tarif' => $z->tarif_per_kg]));

        function ambil(nama) {
            return document.querySelector('[name="' + nama + '"]');
        }

        function angka(teks) {
            teks = (teks || '').toString().replace(',', '.').trim();
            return teks === '' ? 0 : parseFloat(teks);
        }

        function rupiah(n) {
            return 'Rp' + Math.round(n).toLocaleString('id-ID');
        }

        function teksBerat(n) {
            return (Math.round(n * 100) / 100).toLocaleString('id-ID') + ' kg';
        }

        function isi(d, pesan) {
            var aktual = ambil('berat_aktual').value.trim();
            document.getElementById('r-aktual').textContent   = (aktual === '' ? '0' : aktual) + ' kg';
            document.getElementById('r-dipakai').textContent  = teksBerat(d.dipakai);
            document.getElementById('r-zona').textContent     = d.zonaTeks;
            document.getElementById('r-tarif').textContent    = rupiah(d.tarif);
            document.getElementById('r-ongkir').textContent   = rupiah(d.ongkir);
            document.getElementById('r-cod').textContent      = rupiah(d.cod);
            document.getElementById('r-asuransi').textContent = rupiah(d.asuransi);
            document.getElementById('r-volum').textContent    = d.volum > 0 ? teksBerat(d.volum) : '-';
            document.getElementById('r-total').textContent    = rupiah(d.total);
            document.getElementById('ringkas-pesan').textContent = pesan || '';
        }

        function hitungPratinjau() {
            var zona  = ambil('zona').value;
            var berat = angka(ambil('berat_aktual').value);
            var kosong = { dipakai: 0, volum: 0, zonaTeks: '-', tarif: 0, ongkir: 0, cod: 0, asuransi: 0, total: 0 };

            if (zona === '' || tarifZona[zona] === undefined) {
                isi(kosong, 'Pilih zona (klik "Cek Zona & Wilayah" atau isi zona manual).');
                return;
            }

            var zonaTeks = 'Zona ' + zona + ' ' + (ambil('zona_manual').checked ? '(manual)' : '(otomatis)');
            var tarif    = tarifZona[zona].tarif;
            kosong.zonaTeks = zonaTeks;
            kosong.tarif = tarif;

            if (isNaN(berat) || berat <= 0 || berat > 1000) {
                isi(kosong, 'Isi berat lebih dari 0 dan maksimal 1000 kg.');
                return;
            }

            var volum = 0;
            var p = angka(ambil('panjang').value), l = angka(ambil('lebar').value), tg = angka(ambil('tinggi').value);
            if (p > 0 && l > 0 && tg > 0) {
                volum = (p * l * tg) / 6000;
            }
            var dipakai = Math.max(berat, volum);
            var tertagih = Math.ceil(Math.round(dipakai * 10000) / 10000);
            if (tertagih < 1) {
                tertagih = 1;
            }
            var ongkir   = tertagih * tarif;

            if (ambil('layanan').value === 'express') {
                ongkir = Math.round(ongkir * 1.5);
            }

            var biayaCod = 0;
            if (ambil('cod').checked) {
                var nilaiCod = angka(ambil('nilai_cod').value);
                if (nilaiCod > 0) {
                    biayaCod = Math.max(2000, Math.round(nilaiCod * 0.02));
                }
            }

            var biayaAsuransi = 0;
            if (ambil('asuransi').checked) {
                var nilaiBarang = angka(ambil('nilai_barang').value);
                if (nilaiBarang > 0) {
                    biayaAsuransi = Math.round(nilaiBarang * 0.005);
                }
            }

            isi({
                dipakai: tertagih,
                volum: volum,
                asuransi: biayaAsuransi,
                zonaTeks: zonaTeks,
                tarif: tarif,
                ongkir: ongkir,
                cod: biayaCod,
                total: ongkir + biayaCod + biayaAsuransi
            }, '');
        }

        var kolom = ['zona', 'zona_manual', 'berat_aktual', 'panjang', 'lebar', 'tinggi', 'layanan', 'cod', 'nilai_cod', 'asuransi', 'nilai_barang'];
        for (var i = 0; i < kolom.length; i++) {
            ambil(kolom[i]).addEventListener('input', hitungPratinjau);
            ambil(kolom[i]).addEventListener('change', hitungPratinjau);
        }

        function aturKotakCod() {
            document.getElementById('kotak-cod').style.display = ambil('cod').checked ? '' : 'none';
        }
        ambil('cod').addEventListener('change', aturKotakCod);
        aturKotakCod();

        function aturKotakAsuransi() {
            document.getElementById('kotak-asuransi').style.display = ambil('asuransi').checked ? '' : 'none';
        }
        ambil('asuransi').addEventListener('change', aturKotakAsuransi);
        aturKotakAsuransi();

        hitungPratinjau();
    </script>
@endsection
