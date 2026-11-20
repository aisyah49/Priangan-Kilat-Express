<template>
  <ion-page>
    <div class="bar-judul">COD Belum Disetor</div>

    <ion-content>
      <div class="halaman">
        <p v-if="pesan" class="pesan-error">{{ pesan }}</p>

        <div class="kartu total-cod">
          <div class="label">Total COD belum disetor</div>
          <div class="nilai">{{ rupiah(belum) }}</div>
          <div class="kecil">Sudah disetor: {{ rupiah(sudah) }}</div>
        </div>

        <div class="sub-judul">Paket COD terkirim</div>

        <div class="saring">
          <button :class="{ aktif: saring === 'semua' }" @click="saring = 'semua'">Semua</button>
          <button :class="{ aktif: saring === 'belum' }" @click="saring = 'belum'">Belum disetor</button>
          <button :class="{ aktif: saring === 'sudah' }" @click="saring = 'sudah'">Sudah disetor</button>
        </div>

        <p v-if="memuat" class="kecil tengah">Memuat data...</p>
        <p v-if="!memuat && tampil.length === 0" class="kecil tengah">Tidak ada paket COD.</p>

        <div class="kartu" v-for="p in tampil" :key="p.id">
          <div class="baris-atas">
            <span class="resi">{{ p.no_resi }}</span>
            <b>{{ rupiah(p.nilai_cod) }}</b>
          </div>
          <div class="baris-atas">
            <span>Terkirim {{ tanggal(p.terkirim_pada) }}</span>
            <span class="lencana" :class="p.sudah_disetor ? 'ok' : 'tunggu'">
              {{ p.sudah_disetor ? 'Sudah disetor' : 'Belum disetor' }}
            </span>
          </div>
        </div>
      </div>
    </ion-content>

    <MenuBawah aktif="cod" />
  </ion-page>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonContent, onIonViewWillEnter } from '@ionic/vue';
import MenuBawah from '../components/MenuBawah.vue';
import { panggil, pesanDari, rupiah, tanganiAkses } from '../api';

const router = useRouter();
const daftar = ref([]);
const belum = ref(0);
const sudah = ref(0);
const pesan = ref('');
const memuat = ref(true);
const saring = ref('semua');

const tampil = computed(() => {
  if (saring.value === 'belum') {
    return daftar.value.filter((p) => !p.sudah_disetor);
  }
  if (saring.value === 'sudah') {
    return daftar.value.filter((p) => p.sudah_disetor);
  }
  return daftar.value;
});

// "20-11-2026 10:30" -> "20-11-2026"
function tanggal(teks) {
  return teks ? teks.split(' ')[0] : '-';
}

async function muat() {
  memuat.value = true;
  pesan.value = '';

  const hasil = await panggil('GET', '/kurir/cod');
  memuat.value = false;

  if (tanganiAkses(hasil, router)) {
    return;
  }
  if (!hasil.ok) {
    pesan.value = pesanDari(hasil);
    return;
  }

  belum.value = hasil.data.total_belum_disetor;
  sudah.value = hasil.data.total_sudah_disetor;
  daftar.value = hasil.data.paket;
}

onIonViewWillEnter(muat);
</script>