<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const logout = async () => {
  await auth.logout();
  router.push('/login');
};
</script>

<template>
  <div class="app">
    <header class="header">
      <div>
        <h2>CloudOps Platform</h2>
        <p>Service monitoring & incident management</p>
      </div>

      <nav>
        <RouterLink to="/">Services</RouterLink>
        <button @click="logout">Logout</button>
      </nav>
    </header>

    <main class="main">
      <slot />
    </main>

    <footer class="footer">
      CloudOps Platform · Laravel · Vue · Docker · SRE Learning Project
    </footer>
  </div>
</template>

<style scoped>
.app {
  min-height: 100vh;
  background: #f5f7fb;
  display: flex;
  flex-direction: column;
}

.header {
  background: #111827;
  color: white;
  padding: 20px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header h2 {
  margin: 0;
}

.header p {
  margin: 4px 0 0;
  color: #cbd5e1;
}

nav {
  display: flex;
  gap: 16px;
  align-items: center;
}

nav a {
  color: white;
  text-decoration: none;
}

button {
  background: #ef4444;
  color: white;
  border: 0;
  padding: 10px 14px;
  border-radius: 8px;
  cursor: pointer;
}

.main {
  flex: 1;
  padding: 32px 40px;
}

.footer {
  padding: 16px 40px;
  background: white;
  color: #6b7280;
  border-top: 1px solid #e5e7eb;
}
</style>
