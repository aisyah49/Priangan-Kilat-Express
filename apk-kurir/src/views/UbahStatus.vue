<template>
  <ion-page>
    <div class="bar-judul">
      <button class="kembali" @click="kembali">&lt;</button>
      Ubah Status
    </div>

    <ion-content>
      <div class="halaman">
        <p v-if="memuat" class="kecil tengah">Memuat paket...</p>

        <div v-if="paket" class="kartu">
          <div class="resi">{{ paket.no_resi }}</div>
          <div>Penerima: {{ paket.nama_penerima }}</div>
          <div>Telepon: {{ paket.telepon_penerima }}</div>
          <div>Kota: {{ paket.kota_tujuan }}</div>
          <div>COD: {{ paket.cod ? rupiah(paket.nilai_cod) : 'Non-COD' }}</div>
          <div v-if="paket.jumlah_gagal_kirim > 0" class="kecil">Gagal kirim sebelumnya: {{ paket.jumlah_gagal_kirim }}&times;</div>
        </div>

        <p v-if="pesan" class="pesan-error">{{ pesan }}</p>

        <p v-if="paket && paket.status !== 'dikirim'" class="pesan-error">
          Paket ini berstatus {{ paket.status_nama }} dan tidak dapat diubah lagi.
        </p>

        <div v-if="paket && paket.status === 'dikirim'">
          <label class="teks">Hasil pengantaran</label>
          <div class="pilihan" @click="hasil = 'terkirim'">
            <span class="bulat" :class="{ pilih: hasil === 'terkirim' }"></span> Terkirim
          </div>
          <div class="pilihan" @click="hasil = 'gagal_kirim'">
            <span class="bulat" :class="{ pilih: hasil === 'gagal_kirim' }"></span> Gagal Kirim
          </div>

          <label class="teks">Catatan (wajib untuk Gagal Kirim)</label>
          <textarea class="isian" v-model="catatan" placeholder="Tulis catatan"></textarea>

          <button class="tombol" :disabled="menyimpan" @click="simpan">{{ menyimpan ? 'Menyimpan...' : 'Simpan' }}</button>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { IonPage, IonContent, onIonViewWillEnter } from '@ionic/vue';
import { panggil, pesanDari, rupiah, tanganiAkses } from '../api';

const route = useRoute();
const router = useRouter();

const paket = ref(null);
const hasil = ref('terkirim');
const catatan = ref('');
const pesan = ref('');
const memuat = ref(true);
const menyimpan = ref(false);

async function muat() {
  memuat.value = true;
  pesan.value = '';
  paket.value = null;
  hasil.value = 'terkirim';
  catatan.value = '';

  const jawab = await panggil('GET', '/kurir/paket/' + route.params.id);
  memuat.value = false;

  if (tanganiAkses(jawab, router)) {
    return;
  }
  if (!jawab.ok) {
    pesan.value = pesanDari(jawab);
    return;
  }
  paket.value = jawab.data.paket;
}

function kembali() {
  router.replace('/paket');
}

async function simpan() {
  pesan.value = '';

  if (hasil.value === 'gagal_kirim' && catatan.value.trim() === '') {
    pesan.value = 'Catatan wajib diisi untuk Gagal Kirim.';
    return;
  }

  menyimpan.value = true;
  const jawab = await panggil('POST', '/kurir/paket/' + paket.value.id + '/status', {
    status: hasil.value,
    catatan: catatan.value.trim(),
  });
  menyimpan.value = false;

  if (tanganiAkses(jawab, router)) {
    return;
  }
  if (!jawab.ok) {
    pesan.value = pesanDari(jawab);
    return;
  }

  router.replace('/paket');
}

onIonViewWillEnter(muat);
</script>