<template>
  <ion-page>
    <div class="bar-judul">Priangan Kilat Express</div>

    <ion-content>
      <div class="halaman">
        <img class="logo" src="/logo%20ekspedisi.png" alt="Logo" @error="$event.target.style.display = 'none'" />
        <h2 class="judul-besar">Masuk Kurir</h2>

        <label class="teks">Kode kurir</label>
        <input class="isian" v-model="kode" placeholder="KUR-01" autocomplete="off" />

        <label class="teks">Password</label>
        <input class="isian" type="password" v-model="password" placeholder="Masukkan password" @keyup.enter="masuk" />

        <p v-if="pesan" class="pesan-error">{{ pesan }}</p>

        <button class="tombol" :disabled="memuat" @click="masuk">{{ memuat ? 'Memproses...' : 'Masuk' }}</button>

        <p class="kecil tengah" style="margin-top: 16px">Lupa password? Hubungi Admin untuk reset.</p>

        <p class="kecil tengah">
          <a href="#" @click.prevent="bukaServer = !bukaServer">Alamat server</a>
        </p>
        <div v-if="bukaServer" class="kartu">
          <label class="teks" style="margin-top: 0">Alamat API</label>
          <input class="isian" v-model="alamat" placeholder="http://192.168.1.10:8000/api" />
          <button class="tombol garis" style="margin-top: 12px" @click="simpanServer">Simpan alamat</button>
          <p v-if="infoServer" class="kecil">{{ infoServer }}</p>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonContent } from '@ionic/vue';
import { panggil, pesanDari, simpanLogin, ambilAlamat, simpanAlamat } from '../api';

const router = useRouter();
const kode = ref('');
const password = ref('');
const pesan = ref('');
const memuat = ref(false);

const bukaServer = ref(false);
const alamat = ref(ambilAlamat());
const infoServer = ref('');

async function masuk() {
  pesan.value = '';

  if (kode.value.trim() === '' || password.value === '') {
    pesan.value = 'Kode kurir dan password wajib diisi.';
    return;
  }

  memuat.value = true;
  const hasil = await panggil('POST', '/kurir/login', { kode: kode.value.trim(), password: password.value });
  memuat.value = false;

  if (!hasil.ok) {
    pesan.value = pesanDari(hasil);
    return;
  }

  simpanLogin(hasil.data.token, hasil.data.kurir, hasil.data.wajib_ganti_password);
  password.value = '';
  router.replace(hasil.data.wajib_ganti_password ? '/ganti-password' : '/paket');
}

function simpanServer() {
  simpanAlamat(alamat.value);
  alamat.value = ambilAlamat();
  infoServer.value = 'Tersimpan: ' + alamat.value;
}
</script>