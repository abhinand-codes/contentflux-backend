import { defineStore } from 'pinia';
import axios from 'axios';

export const useBlogStore = defineStore('blog', {
    state: () => ({
        blogs: [],
        currentBlog: null,
        loading: false,
        pagination: null,
    }),

    actions: {
        async fetchBlogs(page = 1) {
            this.loading = true;
            try {
                const response = await axios.get(`/api/admin/blogs?page=${page}`);
                this.blogs = response.data.data;
                this.pagination = {
                    current_page: response.data.meta.current_page,
                    last_page: response.data.meta.last_page,
                    per_page: response.data.meta.per_page,
                    total: response.data.meta.total,
                };
                return response.data;
            } catch (error) {
                throw error;
            } finally {
                this.loading = false;
            }
        },

        async fetchBlog(id) {
            this.loading = true;
            try {
                const response = await axios.get(`/api/admin/blogs/${id}`);
                this.currentBlog = response.data.data;
                return response.data.data;
            } catch (error) {
                throw error;
            } finally {
                this.loading = false;
            }
        },

        async createBlog(data) {
            this.loading = true;
            try {
                const formData = new FormData();
                formData.append('title', data.title);
                formData.append('content', data.content);
                formData.append('status', data.status || 'draft');
                if (data.image) {
                    formData.append('image', data.image);
                }

                const response = await axios.post('/api/admin/blogs', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' },
                });
                return response.data;
            } catch (error) {
                throw error;
            } finally {
                this.loading = false;
            }
        },

        async updateBlog(id, data) {
            this.loading = true;
            try {
                const formData = new FormData();
                formData.append('title', data.title);
                formData.append('content', data.content);
                if (data.status) {
                    formData.append('status', data.status);
                }
                if (data.image) {
                    formData.append('image', data.image);
                }

                const response = await axios.put(`/api/admin/blogs/${id}`, formData, {
                    headers: { 'Content-Type': 'multipart/form-data' },
                });
                return response.data;
            } catch (error) {
                throw error;
            } finally {
                this.loading = false;
            }
        },

        async deleteBlog(id) {
            this.loading = true;
            try {
                const response = await axios.delete(`/api/admin/blogs/${id}`);
                return response.data;
            } catch (error) {
                throw error;
            } finally {
                this.loading = false;
            }
        },

        async toggleStatus(id, status) {
            this.loading = true;
            try {
                const response = await axios.patch(`/api/admin/blogs/${id}/status`, { status });
                return response.data;
            } catch (error) {
                throw error;
            } finally {
                this.loading = false;
            }
        },

        clearCurrentBlog() {
            this.currentBlog = null;
        },
    },
});
