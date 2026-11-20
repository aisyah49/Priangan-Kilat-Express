<?php

namespace App\Http\Controllers;

use App\Logika\BuatResi;
use App\Logika\HitungTarif;
use App\Logika\PusatWilayah;
use App\Logika\Telepon;
use App\Logika\UbahStatus;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaketController extends Controller
{
    public function baru()
    {
        return view('paket-baru', [
            'pelanggan'  => Pelanggan::orderBy('nama')->get(),
            'daftarKota' => Paket::select('kota_tujuan')->distinct()->pluck('kota_tujuan'),
            'tarifZona'  => TarifZona::orderBy('zona')->get(),
        ]);
    }

    public function cekZona(Request $request)
    {
        $kota = trim((string) $request->kota_tujuan);

        if ($kota == '') {
            $hasil = ['status' => 'kosong', 'pesan' => 'Isi kota tujuan terlebih dahulu.'];
        } else {
            $cek = PusatWilayah::cek($kota);

            if ($cek['status'] == 'ditemukan') {
                $tarif = TarifZona::where('zona', $cek['zona'])->first();
                $hasil = [
                    'status'    => 'ditemukan',
                    'zona'      => $cek['zona'],
                    'nama_zona' => $tarif->nama_zona ?? '',
                    'pesan'     => 'Kota ' . $kota . ' ditemukan. Zona otomatis: Zona ' . $cek['zona'] . '.',
                ];
            } elseif ($cek['status'] == 'layanan_error') {
                $hasil = [
                    'status' => 'layanan_error',
                    'pesan'  => 'Layanan wilayah tidak dapat dihubungi (periksa .env, API key, atau internet). Silakan isi zona manual.',
                ];
            } else {
                $hasil = [
                    'status' => 'di_luar_zona',
                    'pesan'  => 'Kota tidak dikenali atau di luar cakupan layanan. Silakan isi zona manual.',
                ];
            }
        }

        // Dipanggil dari halaman Input Paket tanpa pindah halaman
        if ($request->expectsJson()) {
            return response()->json($hasil);
        }

        // Cadangan bila JavaScript mati: kembali ke form seperti dulu
        $input = $request->except('_token');
        if ($hasil['status'] == 'ditemukan') {
            $input['zona'] = (string) $hasil['zona'];
            $input['zona_manual'] = '0';
        } elseif ($hasil['status'] != 'kosong') {
            $input['zona_manual'] = '1';
        }

        return back()->withInput($input)->with('zona_info', $hasil['pesan']);
    }

    public function hitung(Request $request)
    {
        $data = $this->siapkan($request);

        if ($data['error'] != null) {
            return back()->withInput()->with('error', $data['error']);
        }

        return back()->withInput()->with('ringkasan', $data);
    }

    public function simpan(Request $request)
    {
        if (Pelanggan::find($request->pelanggan_id) == null) {
            return back()->withInput()->with('error', 'Pilih pengirim (pelanggan) terlebih dahulu.');
        }

        if (trim($request->nama_penerima) == '') {
            return back()->withInput()->with('error', 'Nama penerima wajib diisi.');
        }

        $pesan = Telepon::cekError($request->telepon_penerima);

        if ($pesan != null) {
            return back()->withInput()->with('error', 'Nomor telepon penerima tidak valid: ' . $pesan);
        }

        if (trim($request->alamat_penerima) == '') {
            return back()->withInput()->with('error', 'Alamat penerima wajib diisi.');
        }

        $data = $this->siapkan($request);

        if ($data['error'] != null) {
            return back()->withInput()->with('error', $data['error']);
        }

        $hasil = $data['hasil'];

        DB::beginTransaction();

        try {
            $resi = BuatResi::baru();

            $paket = Paket::create([
                'no_resi'                 => $resi,
                'tanggal_masuk'           => now()->toDateString(),
                'pelanggan_id'            => $request->pelanggan_id,
                'pencatat_id'             => auth()->user()->id,
                'nama_penerima'           => Str::title(trim($request->nama_penerima)),
                'telepon_penerima'        => Telepon::rapikan($request->telepon_penerima),
                'alamat_penerima'         => trim($request->alamat_penerima),
                'kota_tujuan'             => trim($request->kota_tujuan),
                'zona'                    => $data['zona'],
                'zona_manual'             => $data['manual'],
                'berat_aktual'            => str_replace(',', '.', trim((string) $request->berat_aktual)),
                'panjang'                 => $data['panjang'] > 0 ? $data['panjang'] : null,
                'lebar'                   => $data['lebar'] > 0 ? $data['lebar'] : null,
                'tinggi'                  => $data['tinggi'] > 0 ? $data['tinggi'] : null,
                'berat_volumetrik'        => $hasil['berat_volumetrik'],
                'berat_tertagih'          => $hasil['berat_tertagih'],
                'layanan'                 => $request->layanan,
                'tarif_per_kg_saat_input' => $data['tarif'],
                'ongkir'                  => $hasil['ongkir'],
                'cod'                     => $data['cod'],
                'nilai_cod'               => $data['nilai_cod'],
                'biaya_cod'               => $hasil['biaya_cod'],
                'asuransi'                => $data['asuransi'],
                'nilai_barang'            => $data['asuransi'] ? $data['nilai_barang'] : null,
                'biaya_asuransi'          => $hasil['biaya_asuransi'],
                'status'                  => 'diterima',
            ]);

            PaketRiwayat::create([
                'paket_id'     => $paket->id,
                'waktu'        => now(),
                'status_lama'  => null,
                'status_baru'  => 'diterima',
                'pelaku_id'    => auth()->user()->id,
                'pelaku_peran' => 'Admin',
                'catatan'      => 'Paket diterima di loket',
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollback();

            return back()->withInput()->with('error', 'Paket gagal disimpan, silakan coba lagi.');
        }

        return redirect('/admin/paket/' . $paket->no_resi)
            ->with('sukses', 'Paket tersimpan dengan nomor resi ' . $paket->no_resi);
    }

    private function siapkan(Request $request)
    {
        $kota  = trim((string) $request->kota_tujuan);
        $berat = str_replace(',', '.', trim((string) $request->berat_aktual));

        if ($kota == '') {
            return ['error' => 'Kota tujuan wajib diisi.'];
        }

        if (!is_numeric($berat) || $berat <= 0 || $berat > 1000) {
            return ['error' => 'Berat harus lebih dari 0 dan maksimal 1000 kg.'];
        }

        if ($request->layanan != 'reguler' && $request->layanan != 'express') {
            return ['error' => 'Pilih layanan Reguler atau Express.'];
        }

        // ukuran (opsional, O1): boleh dikosongkan
        $ukuran = [];
        foreach (['panjang', 'lebar', 'tinggi'] as $sisi) {
            $nilai = str_replace(',', '.', trim((string) $request->$sisi));
            if ($nilai == '') {
                $nilai = 0;
            } elseif (!is_numeric($nilai) || $nilai < 0 || $nilai > 1000) {
                return ['error' => 'Ukuran ' . $sisi . ' harus berupa angka 0 sampai 1000 cm.'];
            }
            $ukuran[$sisi] = (float) $nilai;
        }
        if (($ukuran['panjang'] > 0 || $ukuran['lebar'] > 0 || $ukuran['tinggi'] > 0)
            && ($ukuran['panjang'] <= 0 || $ukuran['lebar'] <= 0 || $ukuran['tinggi'] <= 0)) {
            return ['error' => 'Ukuran harus diisi lengkap (panjang, lebar, tinggi) atau dikosongkan semua.'];
        }

        $cod = $request->cod == '1';
        $nilaiCod = 0;

        if ($cod) {
            if (!ctype_digit((string) $request->nilai_cod) || (int) $request->nilai_cod < 1) {
                return ['error' => 'Nilai COD harus berupa angka bulat lebih dari 0.'];
            }

            $nilaiCod = (int) $request->nilai_cod;
        }

        $asuransi = $request->asuransi == '1';
        $nilaiBarang = 0;

        if ($asuransi) {
            if (!ctype_digit((string) $request->nilai_barang) || (int) $request->nilai_barang < 1) {
                return ['error' => 'Nilai barang harus berupa angka bulat lebih dari 0.'];
            }

            $nilaiBarang = (int) $request->nilai_barang;
        }

        if ($request->zona_manual == '1') {
            $zona = (int) $request->zona;

            if ($zona < 1 || $zona > 3) {
                return ['error' => 'Pilih zona pada pilihan zona manual.'];
            }

            $manual = true;
        } else {
            $zona = PusatWilayah::cariZona($kota);
            $manual = false;

            if ($zona == null) {
                return ['error' => 'Zona tidak dapat ditentukan otomatis. Klik "Cek Zona & Wilayah" atau isi zona manual.'];
            }
        }

        $tarifZona = TarifZona::where('zona', $zona)->first();

        if ($tarifZona == null) {
            return ['error' => 'Tarif untuk zona tersebut belum tersedia.'];
        }

        $tarif = $tarifZona->tarif_per_kg;

        $hasil = HitungTarif::hitung(
            (float) $berat,
            $ukuran['panjang'],
            $ukuran['lebar'],
            $ukuran['tinggi'],
            $tarif,
            $request->layanan,
            $nilaiCod,
            $nilaiBarang
        );

        return [
            'error'        => null,
            'zona'         => $zona,
            'manual'       => $manual,
            'tarif'        => $tarif,
            'cod'          => $cod,
            'nilai_cod'    => $nilaiCod,
            'panjang'      => $ukuran['panjang'],
            'lebar'        => $ukuran['lebar'],
            'tinggi'       => $ukuran['tinggi'],
            'asuransi'     => $asuransi,
            'nilai_barang' => $nilaiBarang,
            'hasil'        => $hasil,
        ];
    }

    public function index(Request $request)
    {
        $query = Paket::with('kurir')->orderBy('id', 'desc');

        if ($request->status != '') {
            $query->where('status', $request->status);
        }

                if ($request->cari != '') {
            $kata = trim($request->cari);

            $query->where(function ($q) use ($kata) {
                $q->where('no_resi', 'like', '%' . strtoupper($kata) . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $kata . '%')
                  ->orWhere('telepon_penerima', 'like', '%' . $kata . '%')
                  ->orWhereHas('pelanggan', function ($p) use ($kata) {
                      $p->where('nama', 'like', '%' . $kata . '%');         
                  })
                  ->orWhereHas('kurir', function ($k) use ($kata) {
                      $k->where('kode', 'like', '%' . $kata . '%');         
                  });
            });
        }

        return view('paket-daftar', [
            'paket' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function detail($noResi)
    {
        $paket = Paket::with(['pelanggan', 'kurir', 'riwayat.pelaku'])
            ->where('no_resi', $noResi)
            ->firstOrFail();

        // Daftar kurir aktif untuk tombol "Tugaskan Kurir" (hanya bila paket siap ditugaskan)
        $daftarKurir = collect();
        if ($paket->status == 'transit' || ($paket->status == 'gagal_kirim' && $paket->bolehKirimUlang())) {
            $daftarKurir = Kurir::with('user')->orderBy('kode')->get()->filter(function ($k) {
                return $k->user && $k->user->aktif;
            });
            foreach ($daftarKurir as $k) {
                $k->dikirim = $k->jumlahDikirim();
                $k->batas   = $k->batas_paket ?: 20;
            }
        }

        return view('paket-detail', ['paket' => $paket, 'daftarKurir' => $daftarKurir]);
    }

    public function ubahStatus(Request $request, $id)
    {
        $error = UbahStatus::ubah(
            $id,
            $request->status_baru,
            auth()->user(),
            trim((string) $request->catatan)
        );

        if ($error != null) {
            return back()->with('error', $error);
        }

        return back()->with('sukses', 'Status berhasil diubah.');
    }
}
