<script setup>
import { onMounted } from 'vue';
import { RouterLink } from 'vue-router';
import AppLayout from '@/layouts/AppLayout.vue';
import { useServicesStore } from '@/stores/services';

const servicesStore = useServicesStore();

onMounted(() => {
  servicesStore.fetchServices();
});

const statusClass = (status) => {
  return {
    operational: 'badge-success',
    down: 'badge-danger',
    unknown: 'badge-muted',
  }[status] || 'badge-muted';
};
</script>

<template>
  <AppLayout>
    <section class="page-header">
      <div>
        <h1>Monitored Services</h1>
        <p>Track APIs, websites, and internal services from one dashboard.</p>
      </div>

      <RouterLink class="primary-button" to="/services/create">
        Create Service
      </RouterLink>
    </section>

    <p v-if="servicesStore.loading" class="info">Loading services...</p>
    <p v-if="servicesStore.error" class="error">{{ servicesStore.error }}</p>

    <div class="grid">
      <RouterLink
        v-for="service in servicesStore.services"
        :key="service.id"
        :to="`/services/${service.id}`"
        class="card"
      >
        <div class="card-header">
          <h3>{{ service.name }}</h3>
          <span :class="['badge', statusClass(service.status)]">
            {{ service.status }}
          </span>
        </div>

        <p class="description">{{ service.description || 'No description provided.' }}</p>

        <div class="meta">
          <span>{{ service.service_type }}</span>
          <span>{{ service.check_interval_seconds }}s interval</span>
          <span>{{ service.timeout_seconds }}s timeout</span>
        </div>

        <p class="url">{{ service.url }}</p>
      </RouterLink>
    </div>
  </AppLayout>
</template>

<style scoped>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}

.page-header h1 {
  margin: 0;
  font-size: 30px;
  color: #111827;
}

.page-header p {
  margin: 6px 0 0;
  color: #6b7280;
}

.primary-button {
  background: #2563eb;
  color: white;
  padding: 12px 16px;
  border-radius: 10px;
  text-decoration: none;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 18px;
}

.card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 16px;
  padding: 20px;
  text-decoration: none;
  color: inherit;
  box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}

.card:hover {
  border-color: #2563eb;
}

.card-header {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.card h3 {
  margin: 0;
}

.description {
  color: #6b7280;
}

.meta {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 16px 0;
}

.meta span {
  background: #f3f4f6;
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 13px;
}

.url {
  color: #2563eb;
  font-size: 14px;
  word-break: break-all;
}

.badge {
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
}

.badge-success {
  background: #dcfce7;
  color: #166534;
}

.badge-danger {
  background: #fee2e2;
  color: #991b1b;
}

.badge-muted {
  background: #e5e7eb;
  color: #374151;
}

.info {
  color: #2563eb;
}

.error {
  color: #dc2626;
}
</style>
