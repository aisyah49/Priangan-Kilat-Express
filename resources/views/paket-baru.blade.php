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
                <div class="kolom" style="max-width:560px">
                    <label class="teks">Pengirim (pelanggan)</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                        <select name="pelanggan_id" id="pelanggan_id" style="flex:1;min-width:200px">
                            <option value="">Pilih pelanggan</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}" data-telepon="{{ $p->telepon }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} ({{ $p->telepon }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="biru" id="btn-pelanggan-baru" style="padding:9px 16px">+ Pelanggan Baru</button>
                        <button type="button" class="garis" id="btn-data-pelanggan" style="padding:8px 16px">Data Pelanggan</button>
                    </div>

                    <div id="panel-pelanggan" class="kartu" style="display:none;margin:10px 0 0;padding:14px 16px">
                        <div class="baris">
                            <div class="kolom">
                                <label class="teks">Nama pelanggan</label>
                                <input type="text" id="pel-nama" placeholder="Nama lengkap">
                            </div>
                            <div class="kolom">
                                <label class="teks">Telepon</label>
                                <input type="text" id="pel-telepon" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        <button type="button" class="biru" id="btn-pel-simpan" style="padding:8px 18px">Simpan &amp; Pilih</button>
                        <button type="button" class="garis" id="btn-pel-batal" style="padding:7px 16px">Batal</button>
                        <p class="petunjuk" id="pel-pesan" style="color:#991b1b"></p>
                    </div>

                    <div id="panel-daftar" class="kartu" style="display:none;margin:10px 0 0;padding:14px 16px">
                        <input type="text" id="cari-pelanggan" placeholder="Cari nama atau telepon pelanggan..." style="margin-bottom:8px">
                        <div id="daftar-pelanggan" style="max-height:220px;overflow-y:auto"></div>
                        <p class="petunjuk">Klik nama pelanggan untuk memilihnya sebagai pengirim. Untuk mengubah data pelanggan, buka menu <a href="/admin/pelanggan" target="_blank">Data Pelanggan</a>.</p>
                    </div>

                    <p class="petunjuk" id="info-pengirim"></p>
                </div>

                <h3 class="judul-bagian">Data Penerima</h3>
                <div class="kolom">
                    <label class="teks">Nama penerima</label>
                    <input type="text" name="nama_penerima" placeholder="Nama lengkap" value="{{ old('nama_penerima') }}">
                </div>
                <div class="kolom">
                    <label class="teks">Telepon penerima</label>
                    <input type="text" name="telepon_penerima" placeholder="08xxxxxxxxxx" value="{{ old('telepon_penerima') }}">
                </div>

                <div class="kolom">
                    <label class="teks">Alamat penerima</label>
                    <input type="text" name="alamat_penerima" placeholder="Alamat lengkap" value="{{ old('alamat_penerima') }}">
                </div>

                <div class="baris atas">
                    <div class="kolom">
                        <label class="teks">Kota tujuan</label>
                        <input type="text" name="kota_tujuan" id="kota_tujuan" list="kota" autocomplete="off" placeholder="Ketik kota, zona dicek otomatis" value="{{ old('kota_tujuan') }}">
                        <datalist id="kota">
                            @foreach ($daftarKota as $k)
                                <option value="{{ $k }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="kolom" id="kolom-zona" style="display:none">
                        <label class="teks">Zona (isi manual)</label>
                        <div id="zona-status" style="display:none"></div>
                        <input type="hidden" name="zona_manual" id="zona_manual" value="{{ old('zona_manual') == '1' ? '1' : '0' }}">
                        <div id="zona-manual-box">
                            <select name="zona" id="zona">
                                <option value="">Pilih zona manual</option>
                                @foreach ($tarifZona as $t)
                                    <option value="{{ $t->zona }}" {{ old('zona') == $t->zona ? 'selected' : '' }}>
                                        Zona {{ $t->zona }} - {{ $t->nama_zona }} (Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}/kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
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
                <p class="petunjuk" id="info-volum">Ukuran dipakai untuk berat volumetrik (p x l x t / 6000). Bila lebih besar dari berat aktual, itu yang ditagih dan mempengaruhi ongkir.</p>

                <div class="baris atas" style="margin-top:18px">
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
                <style>
                    .struk { background: #fff; border: 1px solid #dbe4f3; border-radius: 12px; padding: 22px 24px; margin-bottom: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.06); }
                    .struk h3 { text-align: center; margin: 0 0 14px; font-size: 18px; color: var(--biru-tua); }
                    .struk .garis-putus { border: 0; border-top: 2px dashed #cbd5e1; margin: 14px 0; }
                    .struk .brs { display: flex; justify-content: space-between; gap: 16px; padding: 4px 0; font-size: 14px; }
                    .struk .brs span:last-child { text-align: right; }
                    .struk .brs.total { font-weight: bold; font-size: 17px; padding-top: 2px; }
                    .struk .rumus { font-size: 12px; color: var(--abu); margin: 0 0 4px; }
                    .struk .catatan { text-align: center; font-size: 12px; color: var(--abu); margin: 14px 0 0; }
                </style>

                <div class="struk">
                    <h3>Ringkasan Biaya</h3>
                    <hr class="garis-putus">

                    <div class="brs"><span>Berat aktual</span><span id="r-aktual">0 kg</span></div>
                    <div class="brs"><span>Berat volumetrik</span><span id="r-volum">-</span></div>
                    <p class="rumus" id="r-rumus"></p>
                    <div class="brs"><span>Berat ditagih (dibulatkan)</span><span id="r-dipakai">0 kg</span></div>

                    <hr class="garis-putus">

                    <div class="brs"><span>Zona</span><span id="r-zona">-</span></div>
                    <div class="brs"><span>Tarif per kg</span><span id="r-tarif">Rp0</span></div>

                    <hr class="garis-putus">

                    <div class="brs"><span>Ongkir</span><span id="r-ongkir">Rp0</span></div>
                    <div class="brs"><span>Biaya COD</span><span id="r-cod">Rp0</span></div>
                    <div class="brs"><span>Biaya asuransi</span><span id="r-asuransi">Rp0</span></div>

                    <hr class="garis-putus">

                    <div class="brs total"><span>Total dibayar</span><span id="r-total">Rp0</span></div>

                    <p class="catatan" id="ringkas-pesan">Isi berat dan kota tujuan untuk melihat perkiraan biaya.</p>
                    <p class="catatan">Angka di layar adalah perkiraan. Angka resmi dihitung ulang oleh server saat paket disimpan.</p>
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
        var zonaOtomatis = null;   // zona hasil cek otomatis (angka) atau null
        var teksZonaRingkas = '-'; // keterangan zona di Ringkasan Biaya saat belum ada zona
        var pesanZona = '';        // pesan dari pengecekan zona

        function ambil(nama) {
            return document.querySelector('[name="' + nama + '"]');
        }
        function id(nama) {
            return document.getElementById(nama);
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
        function token() {
            return document.querySelector('input[name="_token"]').value;
        }

        /* ---------- Pengirim: info + tambah pelanggan baru ---------- */
        function tampilInfoPengirim() {
            var opsi = id('pelanggan_id').options[id('pelanggan_id').selectedIndex];
            id('info-pengirim').textContent = (opsi && opsi.value !== '') ? 'Telepon pengirim: ' + opsi.getAttribute('data-telepon') : '';
        }
        id('pelanggan_id').addEventListener('change', tampilInfoPengirim);

        id('btn-pelanggan-baru').addEventListener('click', function () {
            var panel = id('panel-pelanggan');
            panel.style.display = panel.style.display === 'none' ? '' : 'none';
            id('pel-pesan').textContent = '';
            if (panel.style.display === '') {
                id('pel-nama').focus();
            }
        });
        id('btn-pel-batal').addEventListener('click', function () {
            id('panel-pelanggan').style.display = 'none';
        });

        function simpanPelanggan() {
            var data = new URLSearchParams();
            data.append('nama', id('pel-nama').value);
            data.append('telepon', id('pel-telepon').value);
            id('pel-pesan').style.color = '#475569';
            id('pel-pesan').textContent = 'Menyimpan...';

            fetch('/admin/pelanggan/cepat', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token(), 'Content-Type': 'application/x-www-form-urlencoded' },
                body: data
            })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (h) {
                if (!h.ok || !h.j.ok) {
                    id('pel-pesan').style.color = '#991b1b';
                    id('pel-pesan').textContent = h.j.pesan || 'Pelanggan gagal disimpan.';
                    return;
                }
                var sel = id('pelanggan_id');
                var ada = sel.querySelector('option[value="' + h.j.id + '"]');
                if (!ada) {
                    ada = document.createElement('option');
                    ada.value = h.j.id;
                    ada.textContent = h.j.nama + ' (' + h.j.telepon + ')';
                    ada.setAttribute('data-telepon', h.j.telepon);
                    sel.appendChild(ada);
                }
                sel.value = h.j.id;
                tampilInfoPengirim();
                id('pel-nama').value = '';
                id('pel-telepon').value = '';
                id('panel-pelanggan').style.display = 'none';
                id('info-pengirim').textContent = h.j.pesan + ' Telepon: ' + h.j.telepon;
            })
            .catch(function () {
                id('pel-pesan').style.color = '#991b1b';
                id('pel-pesan').textContent = 'Tidak dapat menghubungi server. Coba lagi.';
            });
        }
        id('btn-pel-simpan').addEventListener('click', simpanPelanggan);
        ['pel-nama', 'pel-telepon'].forEach(function (nama) {
            id(nama).addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); simpanPelanggan(); }
            });
        });

        /* ---------- Data Pelanggan di halaman ini (pilih tanpa pindah halaman) ---------- */
        function isiDaftarPelanggan() {
            var kata = id('cari-pelanggan').value.toLowerCase().trim();
            var kotak = id('daftar-pelanggan');
            var opsi = id('pelanggan_id').options;
            var ada = 0;
            kotak.innerHTML = '';
            for (var i = 0; i < opsi.length; i++) {
                if (opsi[i].value === '') { continue; }
                var teks = opsi[i].textContent.trim();
                if (kata !== '' && teks.toLowerCase().indexOf(kata) === -1) { continue; }
                var tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.textContent = teks;
                tombol.setAttribute('data-id', opsi[i].value);
                tombol.style.cssText = 'display:block;width:100%;text-align:left;background:#fff;border:0;border-bottom:1px solid #e8eef8;padding:8px 6px;cursor:pointer;font:inherit';
                tombol.addEventListener('click', function () {
                    id('pelanggan_id').value = this.getAttribute('data-id');
                    tampilInfoPengirim();
                    id('panel-daftar').style.display = 'none';
                });
                kotak.appendChild(tombol);
                ada++;
            }
            if (ada === 0) {
                kotak.textContent = 'Tidak ada pelanggan yang cocok.';
            }
        }
        id('btn-data-pelanggan').addEventListener('click', function () {
            var panel = id('panel-daftar');
            panel.style.display = panel.style.display === 'none' ? '' : 'none';
            if (panel.style.display === '') {
                id('cari-pelanggan').value = '';
                isiDaftarPelanggan();
                id('cari-pelanggan').focus();
            }
        });
        id('cari-pelanggan').addEventListener('input', isiDaftarPelanggan);
        id('cari-pelanggan').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); }
        });

        /* ---------- Zona: cek otomatis tanpa pindah halaman ---------- */
        var nomorCek = 0;
        var penundaCek = null;

        function setStatusZona(teks, warna) {
            id('zona-status').textContent = teks;
            id('zona-status').style.color = warna;
        }
        function bukaManual(buka) {
            id('kolom-zona').style.display = buka ? '' : 'none';
            id('zona_manual').value = buka ? '1' : '0';
        }

        function cekZona() {
            var kota = ambil('kota_tujuan').value.trim();
            clearTimeout(penundaCek);

            if (kota === '') {
                zonaOtomatis = null;
                bukaManual(false);
                setStatusZona('Zona dicek otomatis setelah kota diisi.', 'var(--abu)');
                teksZonaRingkas = '-';
                pesanZona = '';
                hitungPratinjau();
                return;
            }

            nomorCek++;
            var saya = nomorCek;
            setStatusZona('Memeriksa wilayah...', 'var(--abu)');
            teksZonaRingkas = 'Memeriksa wilayah...';
            pesanZona = '';
            hitungPratinjau();

            var data = new URLSearchParams();
            data.append('kota_tujuan', kota);

            fetch('/admin/paket/cek-zona', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token(), 'Content-Type': 'application/x-www-form-urlencoded' },
                body: data
            })
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (saya !== nomorCek) { return; }   // hasil lama, abaikan
                if (j.status === 'ditemukan') {
                    zonaOtomatis = j.zona;
                    bukaManual(false);
                    setStatusZona('Zona ' + j.zona + ' - ' + j.nama_zona + ' (otomatis)', '#166534');
                    pesanZona = j.pesan;
                } else {
                    zonaOtomatis = null;
                    bukaManual(true);
                    setStatusZona(j.pesan, '#991b1b');
                    teksZonaRingkas = 'Tidak dikenali (isi manual)';
                    pesanZona = j.pesan;
                }
                hitungPratinjau();
            })
            .catch(function () {
                if (saya !== nomorCek) { return; }
                zonaOtomatis = null;
                bukaManual(true);
                setStatusZona('Cek zona gagal. Silakan isi zona manual.', '#991b1b');
                teksZonaRingkas = 'Cek gagal (isi manual)';
                pesanZona = 'Cek zona gagal. Silakan isi zona manual.';
                hitungPratinjau();
            });
        }

        ambil('kota_tujuan').addEventListener('input', function () {
            zonaOtomatis = null;
            teksZonaRingkas = 'Memeriksa wilayah...';
            clearTimeout(penundaCek);
            penundaCek = setTimeout(cekZona, 800);
            hitungPratinjau();
        });
        ambil('kota_tujuan').addEventListener('change', cekZona);
        ambil('kota_tujuan').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); cekZona(); }
        });

        function zonaDipakai() {
            if (id('zona_manual').value === '1') {
                return id('zona').value;
            }
            return zonaOtomatis === null ? '' : String(zonaOtomatis);
        }

        /* ---------- Pratinjau biaya (perkiraan, angka resmi dari server) ---------- */
        function isi(d, pesan) {
            var aktual = ambil('berat_aktual').value.trim();
            id('r-aktual').textContent   = (aktual === '' ? '0' : aktual) + ' kg';
            id('r-volum').textContent    = d.volum > 0 ? teksBerat(d.volum) : '-';
            id('r-rumus').textContent    = d.rumus;
            id('r-dipakai').textContent  = d.dipakai > 0 ? teksBerat(d.dipakai) : '0 kg';
            id('r-zona').textContent     = d.zonaTeks;
            id('r-tarif').textContent    = d.tarif > 0 ? rupiah(d.tarif) : 'Rp0';
            id('r-ongkir').textContent   = d.ongkir === null ? '-' : rupiah(d.ongkir);
            id('r-cod').textContent      = rupiah(d.cod);
            id('r-asuransi').textContent = rupiah(d.asuransi);
            id('r-total').textContent    = d.total === null ? '-' : rupiah(d.total);
            id('ringkas-pesan').textContent = pesan || '';
        }

        function hitungPratinjau() {
            var zona  = zonaDipakai();
            var berat = angka(ambil('berat_aktual').value);

            // berat volumetrik dan asuransi tidak perlu menunggu zona
            var p = angka(ambil('panjang').value), l = angka(ambil('lebar').value), tg = angka(ambil('tinggi').value);
            var volum = 0, rumus = '';
            if (p > 0 && l > 0 && tg > 0) {
                volum = (p * l * tg) / 6000;
                rumus = p + ' x ' + l + ' x ' + tg + ' / 6000 = ' + teksBerat(volum);
            }

            var biayaCod = 0;
            if (ambil('cod').checked) {
                var nilaiCod = angka(ambil('nilai_cod').value);
                if (nilaiCod > 0) { biayaCod = Math.max(2000, Math.round(nilaiCod * 0.02)); }
            }
            var biayaAsuransi = 0;
            if (ambil('asuransi').checked) {
                var nilaiBarang = angka(ambil('nilai_barang').value);
                if (nilaiBarang > 0) { biayaAsuransi = Math.round(nilaiBarang * 0.005); }
            }

            var d = { dipakai: 0, volum: volum, rumus: rumus, zonaTeks: teksZonaRingkas, tarif: 0, ongkir: null, cod: biayaCod, asuransi: biayaAsuransi, total: null };

            if (zona !== '' && tarifZona[zona] !== undefined) {
                d.zonaTeks = 'Zona ' + zona + ' - ' + tarifZona[zona].nama + (id('zona_manual').value === '1' ? ' (manual)' : ' (otomatis)');
                d.tarif = tarifZona[zona].tarif;
            }

            if (isNaN(berat) || berat <= 0 || berat > 1000) {
                isi(d, 'Isi berat lebih dari 0 dan maksimal 1000 kg.');
                return;
            }

            var dipakai  = Math.max(berat, volum);
            var tertagih = Math.ceil(Math.round(dipakai * 10000) / 10000);
            if (tertagih < 1) { tertagih = 1; }
            d.dipakai = tertagih;
            if (volum > berat) { d.rumus += ' (lebih besar dari berat aktual, jadi dipakai)'; }

            if (d.tarif === 0) {
                isi(d, id('zona_manual').value === '1' ? (pesanZona || 'Pilih zona manual di kolom Zona.') : 'Isi kota tujuan, zona akan terisi otomatis.');
                return;
            }

            var ongkir = tertagih * d.tarif;
            if (ambil('layanan').value === 'express') { ongkir = Math.round(ongkir * 1.5); }
            d.ongkir = ongkir;
            d.total  = ongkir + biayaCod + biayaAsuransi;
            isi(d, '');
        }

        var kolom = ['zona', 'berat_aktual', 'panjang', 'lebar', 'tinggi', 'layanan', 'cod', 'nilai_cod', 'asuransi', 'nilai_barang'];
        for (var i = 0; i < kolom.length; i++) {
            ambil(kolom[i]).addEventListener('input', hitungPratinjau);
            ambil(kolom[i]).addEventListener('change', hitungPratinjau);
        }

        function aturKotak(cek, kotak) {
            id(kotak).style.display = ambil(cek).checked ? '' : 'none';
        }
        ambil('cod').addEventListener('change', function () { aturKotak('cod', 'kotak-cod'); });
        ambil('asuransi').addEventListener('change', function () { aturKotak('asuransi', 'kotak-asuransi'); });
        aturKotak('cod', 'kotak-cod');
        aturKotak('asuransi', 'kotak-asuransi');

        /* ---------- keadaan awal (termasuk setelah error validasi) ---------- */
        tampilInfoPengirim();
        if (id('zona_manual').value === '1') {
            bukaManual(true);
            setStatusZona('Zona diisi manual.', 'var(--abu)');
            hitungPratinjau();
        } else if (ambil('kota_tujuan').value.trim() !== '') {
            cekZona();
        } else {
            hitungPratinjau();
        }
    </script>
@endsection
