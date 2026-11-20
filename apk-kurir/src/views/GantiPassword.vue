<template>
  <ion-page>
    <div class="bar-judul">Ganti Password</div>

    <ion-content>
      <div class="halaman">
        <div class="banner-putus">
          <b>Password sementara harus diganti</b><br />
          sebelum Anda dapat melanjutkan.
        </div>

        <label class="teks">Password baru</label>
        <input class="isian" type="password" v-model="baru" placeholder="Minimal 8 karakter" @keyup.enter="simpan" />

        <p v-if="pesan" class="pesan-error">{{ pesan }}</p>

        <button class="tombol" :disabled="menyimpan" @click="simpan">{{ menyimpan ? 'Menyimpan...' : 'Simpan' }}</button>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonContent } from '@ionic/vue';
import { panggil, pesanDari } from '../api';

const router = useRouter();
const baru = ref('');
const pesan = ref('');
const menyimpan = ref(false);

async function simpan() {
  pesan.value = '';

  if (baru.value.length < 8) {
    pesan.value = 'Password baru minimal 8 karakter.';
    return;
  }

  menyimpan.value = true;
  // Password lama tidak diminta: akun masih memakai password sementara
  const hasil = await panggil('POST', '/kurir/ganti-password', { password_baru: baru.value });
  menyimpan.value = false;

  if (!hasil.ok) {
    if (hasil.status === 401) {
      localStorage.clear();
      router.replace('/login');
      return;
    }
    pesan.value = pesanDari(hasil);
    return;
  }

  localStorage.setItem('wajib', '0');
  router.replace('/paket');
}
</script>