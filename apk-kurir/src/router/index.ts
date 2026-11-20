import { createRouter, createWebHistory } from '@ionic/vue-router';
import { RouteRecordRaw } from 'vue-router';

const routes: Array<RouteRecordRaw> = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: () => import('../views/Login.vue') },
  { path: '/ganti-password', component: () => import('../views/GantiPassword.vue') },
  { path: '/paket', component: () => import('../views/Paket.vue') },
  { path: '/paket/:id', component: () => import('../views/UbahStatus.vue') },
  { path: '/cod', component: () => import('../views/Cod.vue') },
  { path: '/akun', component: () => import('../views/Akun.vue') },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Penjaga halaman: belum login -> ke login; wajib ganti password -> ke halaman ganti password
router.beforeEach((to) => {
  const token = localStorage.getItem('token');

  if (to.path !== '/login' && !token) {
    return '/login';
  }

  if (to.path === '/login' && token) {
    return '/paket';
  }

  if (token && localStorage.getItem('wajib') === '1' && to.path !== '/ganti-password') {
    return '/ganti-password';
  }

  return true;
});

export default router;