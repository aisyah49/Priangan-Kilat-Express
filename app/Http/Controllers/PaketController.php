
<?php

namespace App\Http\Controllers;

use App\Logika\BuatResi;
use App\Logika\HitungTarif;
use App\Logika\PusatWilayah;
use App\Logika\Telepon;
use App\Logika\UbahStatus;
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
        ]);
    }

    public function cekZona(Request $request)
    {
        $kota = trim((string) $request->kota_tujuan);

        if ($kota == '') {
            return back()
                ->withInput()
                ->with('zona_info', 'Isi kota tujuan terlebih dahulu.');
        }

        $zona = PusatWilayah::cariZona($kota);

        $input = $request->except('_token');

        if ($zona == null) {
            $input['zona_manual'] = '1';

            return back()
                ->withInput($input)
                ->with('zona_info', 'Wilayah tidak ditemukan atau berada di luar cakupan API. Silakan pilih zona secara manual.');
        }

        $input['zona'] = (string) $zona;
        $input['zona_manual'] = '0';

        return back()
            ->withInput($input)
            ->with('zona_info', 'Kota ' . $kota . ' berhasil ditemukan. Zona otomatis: Zona ' . $zona . '.');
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
                'berat_aktual'            => $request->berat_aktual,
                'panjang'                 => $request->panjang == '' ? null : $request->panjang,
                'lebar'                   => $request->lebar == '' ? null : $request->lebar,
                'tinggi'                  => $request->tinggi == '' ? null : $request->tinggi,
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
        $berat = $request->berat_aktual;

        if ($kota == '') {
            return ['error' => 'Kota tujuan wajib diisi.'];
        }

        if (!is_numeric($berat) || $berat <= 0 || $berat > 1000) {
            return ['error' => 'Berat harus berupa angka lebih dari 0 (maksimal 1000 kg).'];
        }

        foreach (['panjang', 'lebar', 'tinggi'] as $nama) {
            $nilai = $request->input($nama);

            if ($nilai != '' && (!is_numeric($nilai) || $nilai < 0)) {
                return ['error' => 'Panjang, lebar, dan tinggi harus berupa angka.'];
            }
        }

        if ($request->layanan != 'reguler' && $request->layanan != 'express') {
            return ['error' => 'Pilih layanan Reguler atau Express.'];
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
                return ['error' => 'Zona tidak dapat ditentukan otomatis. Centang "Isi zona manual" lalu pilih zona.'];
            }
        }

        $tarifZona = TarifZona::where('zona', $zona)->first();

        if ($tarifZona == null) {
            return ['error' => 'Tarif untuk zona tersebut belum tersedia.'];
        }

        $tarif = $tarifZona->tarif_per_kg;

        $hasil = HitungTarif::hitung(
            (float) $berat,
            (float) $request->panjang,
            (float) $request->lebar,
            (float) $request->tinggi,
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
            $query->where('no_resi', 'like', '%' . strtoupper(trim($request->cari)) . '%');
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

        return view('paket-detail', ['paket' => $paket]);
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