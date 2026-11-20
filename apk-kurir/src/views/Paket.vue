<template>
  <ion-page>
    <div class="bar-judul">Paket Saya</div>

    <ion-content>
      <div class="halaman">
        <p v-if="pesan" class="pesan-error">{{ pesan }}</p>
        <p v-if="memuat" class="kecil tengah">Memuat paket...</p>
        <p v-if="!memuat && !pesan && paket.length === 0" class="kecil tengah">Tidak ada paket yang sedang dikirim.</p>

        <div class="kartu klik" v-for="p in paket" :key="p.id" @click="buka(p.id)">
          <div class="baris-atas">
            <span class="resi">{{ p.no_resi }}</span>
            <span class="lencana s-dikirim">{{ p.status_nama }}</span>
          </div>
          <div>Penerima: {{ p.nama_penerima }}</div>
          <div>{{ p.kota_tujuan }} - {{ p.cod ? 'COD ' + rupiah(p.nilai_cod) : 'Non-COD' }}</div>
          <div class="tautan">Ubah status &gt;</div>
        </div>
      </div>
    </ion-content>

    <MenuBawah aktif="paket" />
  </ion-page>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonContent, onIonViewWillEnter } from '@ionic/vue';
import MenuBawah from '../components/MenuBawah.vue';
import { panggil, pesanDari, rupiah, tanganiAkses } from '../api';

const router = useRouter();
const paket = ref([]);
const pesan = ref('');
const memuat = ref(true);

async function muat() {
  memuat.value = true;
  pesan.value = '';

  const hasil = await panggil('GET', '/kurir/paket');
  memuat.value = false;

  if (tanganiAkses(hasil, router)) {
    return;
  }
  if (!hasil.ok) {
    pesan.value = pesanDari(hasil);
    return;
  }
  paket.value = hasil.data.paket;
}

function buka(id) {
  router.push('/paket/' + id);
}

// Dipanggil setiap halaman ini tampil lagi (mis. sesudah mengubah status)
onIonViewWillEnter(muat);
</script>