import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/views/HomeView.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home,
  },
  {
    path: '/kelas',
    name: 'Kelas',
    component: () => import('@/views/Kelas.vue'),
  },
  {
    path: '/tagihan-briva',
    name: 'TagihanBriva',
    component: () => import('@/views/TagihanBriva.vue'),
  },
  {
    path: '/jurusan',
    name: 'Jurusan',
    component: () => import('@/views/Jurusan.vue'),
  },
  {
    path: '/mahasiswa',
    name: 'Mahasiswa',
    component: () => import('@/views/Mahasiswa.vue'),
  },
  {
    path: '/semester-aktif',
    name: 'SemesterAktif',
    component: () => import('@/views/Semester.vue'),
  },
  {
    path: '/tagihan-manual',
    name: 'TagihanManual',
    component: () => import('@/views/TagihanManual.vue'),
  },
  {
    path: '/tagihan-brivaCopy',
    name: 'TagihanBrivaCopy',
    component: () => import('@/views/TagihanBrivaCopy.vue'),
  },
  {
    path: '/komponen-biaya',
    name: 'KomponenBiaya',
    component: () => import('@/views/KomponenBiaya.vue'),
  },
  {
    path: '/student-payments',
    name: 'StudentPayments',
    component: () => import('@/views/StudentPayments.vue'),
  },
  {
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

export default router
