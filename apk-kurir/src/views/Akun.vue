<template>
  <ion-page>
    <div class="bar-judul">Akun Saya</div>

    <ion-content>
      <div class="halaman">
        <div class="kartu">
          <div class="resi">{{ nama }}</div>
          <div class="kecil">Kode kurir: {{ kode }}</div>
        </div>

        <h3 style="margin: 18px 0 0; font-size: 17px">Ganti Password</h3>

        <label class="teks">Password lama</label>
        <input class="isian" type="password" v-model="lama" placeholder="********" />

        <label class="teks">Password baru</label>
        <input class="isian" type="password" v-model="baru" placeholder="Minimal 8 karakter" />

        <p v-if="pesan" class="pesan-error">{{ pesan }}</p>
        <p v-if="sukses" class="pesan-sukses">{{ sukses }}</p>

        <button class="tombol" :disabled="menyimpan" @click="simpan">{{ menyimpan ? 'Menyimpan...' : 'Simpan' }}</button>
        <button class="tombol garis" @click="logout">Keluar</button>
      </div>
    </ion-content>

    <MenuBawah aktif="akun" />
  </ion-page>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonContent, onIonViewWillEnter } from '@ionic/vue';
import MenuBawah from '../components/MenuBawah.vue';
import { panggil, pesanDari, keluar, tanganiAkses } from '../api';

const router = useRouter();
const nama = ref('');
const kode = ref('');
const lama = ref('');
const baru = ref('');
const pesan = ref('');
const sukses = ref('');
const menyimpan = ref(false);

onIonViewWillEnter(() => {
  nama.value = localStorage.getItem('nama') || '';
  kode.value = localStorage.getItem('kode') || '';
  pesan.value = '';
  sukses.value = '';
});

async function simpan() {
  pesan.value = '';
  sukses.value = '';

  if (lama.value === '' || baru.value === '') {
    pesan.value = 'Password lama dan password baru wajib diisi.';
    return;
  }
  if (baru.value.length < 8) {
    pesan.value = 'Password baru minimal 8 karakter.';
    return;
  }

  menyimpan.value = true;
  const hasil = await panggil('POST', '/kurir/ganti-password', {
    password_lama: lama.value,
    password_baru: baru.value,
  });
  menyimpan.value = false;

  if (tanganiAkses(hasil, router)) {
    return;
  }
  if (!hasil.ok) {
    pesan.value = pesanDari(hasil);
    return;
  }

  sukses.value = hasil.data.pesan;
  lama.value = '';
  baru.value = '';
}

function logout() {
  keluar(router);
}
</script>