import { createRouter, createWebHistory } from 'vue-router';
import Login from '@/views/Login.vue';
import ServicesList from '@/views/ServicesList.vue';
import ServiceDetail from '@/views/ServiceDetail.vue';
import CreateService from '@/views/CreateService.vue';

const routes = [
  { path: '/login', name: 'login', component: Login },

  {
    path: '/',
    name: 'services',
    component: ServicesList,
    meta: { requiresAuth: true },
  },
  {
    path: '/services/create',
    name: 'services.create',
    component: CreateService,
    meta: { requiresAuth: true },
  },
  {
    path: '/services/:id',
    name: 'services.show',
    component: ServiceDetail,
    meta: { requiresAuth: true },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const token = localStorage.getItem('access_token');

  if (to.meta.requiresAuth && !token) {
    return { name: 'login' };
  }

  if (to.name === 'login' && token) {
    return { name: 'services' };
  }
});

export default router;
