import { defineStore } from 'pinia';
import api from '@/services/api';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('access_token'),
    errors: null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
  },

  actions: {
    async login(credentials) {
      this.errors = null;

      try {
        const response = await api.post('/auth/login', credentials);

        this.token = response.data.data.access_token;
        this.user = response.data.data.user;

        localStorage.setItem('access_token', this.token);

        return true;
      } catch (error) {
        this.errors = error.response?.data?.message || 'Login failed';
        return false;
      }
    },

    async fetchUser() {
      const response = await api.get('/auth/me');
      this.user = response.data.data.user;
    },

    async logout() {
      try {
        await api.post('/auth/logout');
      } catch (error) {
        // Ignore logout API errors locally
      }

      this.user = null;
      this.token = null;
      localStorage.removeItem('access_token');
    },
  },
});
