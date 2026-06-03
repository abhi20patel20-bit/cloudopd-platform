import { defineStore } from 'pinia';
import api from '@/services/api';

export const useServicesStore = defineStore('services', {
  state: () => ({
    services: [],
    selectedService: null,
    loading: false,
    error: null,
  }),

  actions: {
    async fetchServices() {
      this.loading = true;
      this.error = null;

      try {
        const response = await api.get('/monitored-services');
        this.services = response.data.data;
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to load services';
      } finally {
        this.loading = false;
      }
    },

    async fetchService(id) {
      this.loading = true;
      this.error = null;

      try {
        const response = await api.get(`/monitored-services/${id}`);
        this.selectedService = response.data.data;
      } catch (error) {
        this.error = error.response?.data?.message || 'Failed to load service';
      } finally {
        this.loading = false;
      }
    },

    async runHealthCheck(id) {
      this.error = null;

      try {
        await api.post(`/monitored-services/${id}/dispatch-check`);

        await this.fetchService(id);

        await this.fetchServices();

        return true;
      } catch (error) {
        this.error =
          error.response?.data?.message ||
          'Failed to run health check';

        return false;
      }
    },
  },
});
