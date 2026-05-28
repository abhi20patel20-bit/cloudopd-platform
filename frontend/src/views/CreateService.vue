<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '@/layouts/AppLayout.vue';
import api from '@/services/api';

const router = useRouter();

const loading = ref(false);
const errors = ref(null);

const form = reactive({
  name: '',
  description: '',
  url: '',
  service_type: 'website',
  check_interval_seconds: 60,
  timeout_seconds: 10,
});

const submit = async () => {
  loading.value = true;
  errors.value = null;

  try {
    await api.post('/monitored-services', form);

    router.push('/');
  } catch (error) {
    errors.value =
      error.response?.data?.message ||
      'Failed to create monitored service';
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <AppLayout>
    <section class="page-header">
      <div>
        <h1>Create Monitored Service</h1>
        <p>Add a new service for health monitoring.</p>
      </div>
    </section>

    <section class="card">
      <form @submit.prevent="submit" class="form">
        <div class="form-group">
          <label>Service Name</label>
          <input v-model="form.name" type="text" placeholder="Payments API" />
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea
            v-model="form.description"
            rows="4"
            placeholder="Describe the service"
          />
        </div>

        <div class="form-group">
          <label>Service URL</label>
          <input
            v-model="form.url"
            type="text"
            placeholder="https://api.example.com/health"
          />
        </div>

        <div class="grid">
          <div class="form-group">
            <label>Service Type</label>

            <select v-model="form.service_type">
              <option value="website">Website</option>
              <option value="api">API</option>
              <option value="internal">Internal</option>
            </select>
          </div>

          <div class="form-group">
            <label>Check Interval (seconds)</label>

            <input
              v-model="form.check_interval_seconds"
              type="number"
            />
          </div>

          <div class="form-group">
            <label>Timeout (seconds)</label>

            <input
              v-model="form.timeout_seconds"
              type="number"
            />
          </div>
        </div>

        <p v-if="errors" class="error">
          {{ errors }}
        </p>

        <div class="actions">
          <button type="submit" :disabled="loading">
            {{ loading ? 'Creating...' : 'Create Service' }}
          </button>
        </div>
      </form>
    </section>
  </AppLayout>
</template>

<style scoped>
.page-header {
  margin-bottom: 24px;
}

.page-header h1 {
  margin: 0;
  font-size: 30px;
  color: #111827;
}

.page-header p {
  color: #6b7280;
  margin-top: 6px;
}

.card {
  background: white;
  border-radius: 20px;
  padding: 28px;
  box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
  border: 1px solid #e5e7eb;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 22px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 18px;
}

label {
  margin-bottom: 8px;
  font-weight: 600;
  color: #374151;
}

input,
textarea,
select {
  padding: 12px 14px;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  font-size: 15px;
}

input:focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #2563eb;
}

.actions {
  display: flex;
  justify-content: flex-end;
}

button {
  background: #2563eb;
  color: white;
  border: 0;
  padding: 12px 18px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 700;
}

button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.error {
  background: #fee2e2;
  color: #991b1b;
  padding: 12px;
  border-radius: 10px;
}
</style>
