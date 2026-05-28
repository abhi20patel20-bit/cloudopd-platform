<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const auth = useAuthStore();

const email = ref('');
const password = ref('');
const loading = ref(false);

const submit = async () => {
  loading.value = true;

  const success = await auth.login({
    email: email.value,
    password: password.value,
  });

  loading.value = false;

  if (success) {
    router.push('/');
  }
};
</script>

<template>
  <div class="login-page">
    <section class="login-card">
      <div class="brand">
        <h1>CloudOps Platform</h1>
        <p>Monitor services, track incidents, and manage reliability.</p>
      </div>

      <form @submit.prevent="submit" class="form">
        <div>
          <label>Email</label>
          <input v-model="email" type="email" placeholder="admin@example.com" />
        </div>

        <div>
          <label>Password</label>
          <input v-model="password" type="password" placeholder="password123" />
        </div>

        <p v-if="auth.errors" class="error">
          {{ auth.errors }}
        </p>

        <button type="submit" :disabled="loading">
          {{ loading ? 'Logging in...' : 'Login' }}
        </button>
      </form>
    </section>
  </div>
</template>

<style scoped>
.login-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #111827, #1e3a8a);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  box-sizing: border-box;
}

.login-card {
  width: 100%;
  max-width: 420px;
  background: white;
  border-radius: 20px;
  padding: 32px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
  box-sizing: border-box;
}

.brand {
  margin-bottom: 28px;
}

.brand h1 {
  margin: 0;
  color: #111827;
  font-size: 28px;
  line-height: 1.2;
}

.brand p {
  color: #6b7280;
  margin: 10px 0 0;
  line-height: 1.5;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.form > div {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

label {
  font-weight: 600;
  color: #374151;
  font-size: 14px;
}

input {
  width: 100%;
  box-sizing: border-box;
  padding: 13px 14px;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  font-size: 15px;
}

input:focus {
  outline: none;
  border-color: #2563eb;
}

button {
  margin-top: 4px;
  width: 100%;
  background: #2563eb;
  color: white;
  border: 0;
  padding: 13px 16px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 700;
  font-size: 15px;
}

button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.error {
  margin: 0;
  background: #fee2e2;
  color: #991b1b;
  padding: 10px 12px;
  border-radius: 10px;
  line-height: 1.4;
}

@media (max-width: 480px) {
  .login-page {
    padding: 16px;
    align-items: flex-start;
    padding-top: 48px;
  }

  .login-card {
    padding: 24px;
    border-radius: 16px;
  }

  .brand h1 {
    font-size: 24px;
  }
}
</style>
