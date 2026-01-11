import { defineStore } from 'pinia';
import axios from 'axios';

export const useDashboardStore = defineStore('dashboard', {
    state: () => ({
        stats: {
            total_blogs: 0,
            published_blogs: 0,
            draft_blogs: 0,
            total_views: 0,
        },
        loading: false,
        error: null,
    }),

    actions: {
        async fetchStats() {
            this.loading = true;
            this.error = null;
            try {
                const response = await axios.get('/api/admin/dashboard');
                this.stats = response.data.data;
                return response.data.data;
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to fetch dashboard stats';
                throw error;
            } finally {
                this.loading = false;
            }
        },
    },
});
