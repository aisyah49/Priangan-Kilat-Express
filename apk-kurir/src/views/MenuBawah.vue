<template>
  <div class="tab-bawah">
    <a :class="{ aktif: aktif === 'paket' }" @click="pindah('/paket')">
      <div class="kotak"></div>
      Paket
    </a>
    <a :class="{ aktif: aktif === 'cod' }" @click="pindah('/cod')">
      <div class="kotak"></div>
      COD
    </a>
    <a :class="{ aktif: aktif === 'akun' }" @click="pindah('/akun')">
      <div class="kotak"></div>
      Akun
    </a>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';

defineProps({ aktif: String });

const router = useRouter();

function pindah(alamat) {
  router.replace(alamat);
}
</script>