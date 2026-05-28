<script setup>
import { onMounted } from 'vue';
import { useRoute } from 'vue-router';
import AppLayout from '@/layouts/AppLayout.vue';
import { useServicesStore } from '@/stores/services';

const route = useRoute();
const servicesStore = useServicesStore();

onMounted(() => {
  servicesStore.fetchService(route.params.id);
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
    <p v-if="servicesStore.loading">Loading service...</p>
    <p v-if="servicesStore.error" class="error">{{ servicesStore.error }}</p>

    <section v-if="servicesStore.selectedService" class="detail">
      <div class="top-card">
        <div>
          <h1>{{ servicesStore.selectedService.name }}</h1>
          <p>{{ servicesStore.selectedService.description || 'No description provided.' }}</p>
        </div>

        <span :class="['badge', statusClass(servicesStore.selectedService.status)]">
          {{ servicesStore.selectedService.status }}
        </span>
      </div>

      <div class="grid">
        <div class="card">
          <h3>Service URL</h3>
          <p class="url">{{ servicesStore.selectedService.url }}</p>
        </div>

        <div class="card">
          <h3>Check Settings</h3>
          <p>Interval: {{ servicesStore.selectedService.check_interval_seconds }} seconds</p>
          <p>Timeout: {{ servicesStore.selectedService.timeout_seconds }} seconds</p>
        </div>

        <div class="card">
          <h3>Service Type</h3>
          <p>{{ servicesStore.selectedService.service_type }}</p>
        </div>
      </div>

      <section class="card">
        <h2>Recent Health Checks</h2>

        <p v-if="!servicesStore.selectedService.health_checks?.length">
          No health checks recorded yet.
        </p>

        <table v-else>
          <thead>
            <tr>
              <th>Status Code</th>
              <th>Response Time</th>
              <th>Successful</th>
              <th>Checked At</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="check in servicesStore.selectedService.health_checks"
              :key="check.id"
            >
              <td>{{ check.status_code || 'N/A' }}</td>
              <td>{{ check.response_time_ms }}ms</td>
              <td>{{ check.is_successful ? 'Yes' : 'No' }}</td>
              <td>{{ check.checked_at }}</td>
            </tr>
          </tbody>
        </table>
      </section>

      <section class="card">
        <h2>Incidents</h2>

        <p v-if="!servicesStore.selectedService.incidents?.length">
          No incidents recorded.
        </p>

        <table v-else>
          <thead>
            <tr>
              <th>Title</th>
              <th>Severity</th>
              <th>Status</th>
              <th>Started</th>
              <th>Resolved</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="incident in servicesStore.selectedService.incidents"
              :key="incident.id"
            >
              <td>{{ incident.title }}</td>
              <td>{{ incident.severity }}</td>
              <td>{{ incident.status }}</td>
              <td>{{ incident.started_at }}</td>
              <td>{{ incident.resolved_at || 'N/A' }}</td>
            </tr>
          </tbody>
        </table>
      </section>
    </section>
  </AppLayout>
</template>

<style scoped>
.detail {
  display: flex;
  flex-direction: column;
  gap: 22px;
}

.top-card {
  background: white;
  border-radius: 20px;
  padding: 28px;
  box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
  border: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

.top-card h1 {
  margin: 0;
  font-size: 30px;
  color: #111827;
}

.top-card p {
  color: #6b7280;
  margin: 8px 0 0;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 18px;
}

.card {
  background: white;
  border-radius: 20px;
  padding: 24px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}

.card h2,
.card h3 {
  margin-top: 0;
  color: #111827;
}

.url {
  color: #2563eb;
  word-break: break-all;
}

.badge {
  height: fit-content;
  padding: 8px 12px;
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

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 14px;
}

th,
td {
  padding: 12px;
  border-bottom: 1px solid #e5e7eb;
  text-align: left;
}

th {
  color: #374151;
  background: #f9fafb;
}

.error {
  background: #fee2e2;
  color: #991b1b;
  padding: 12px;
  border-radius: 10px;
}
</style>
