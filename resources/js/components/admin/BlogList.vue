<template>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Blogs</h1>
            <router-link
                to="/admin/blogs/create"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition"
            >
                + Create Blog
            </router-link>
        </div>

        <div v-if="loading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
            <p class="mt-2 text-gray-600">Loading blogs...</p>
        </div>

        <div v-else-if="blogs.length === 0" class="text-center py-12 text-gray-500">
            No blogs found. Create your first blog!
        </div>

        <div v-else>
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="blog in blogs" :key="blog.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ blog.title }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="[
                                        'px-2 py-1 text-xs font-semibold rounded-full',
                                        blog.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
                                    ]"
                                >
                                    {{ blog.status === 'published' ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ formatDate(blog.created_at) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <router-link
                                        :to="`/admin/blogs/${blog.id}/edit`"
                                        class="text-blue-600 hover:text-blue-900"
                                        :disabled="actionLoading"
                                    >
                                        Edit
                                    </router-link>
                                    <button
                                        @click="toggleStatus(blog)"
                                        :disabled="actionLoading"
                                        :class="[
                                            'px-3 py-1 rounded text-xs',
                                            blog.status === 'published'
                                                ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200'
                                                : 'bg-green-100 text-green-800 hover:bg-green-200',
                                            actionLoading && 'opacity-50 cursor-not-allowed'
                                        ]"
                                    >
                                        {{ blog.status === 'published' ? 'Unpublish' : 'Publish' }}
                                    </button>
                                    <button
                                        @click="confirmDelete(blog)"
                                        :disabled="actionLoading"
                                        class="text-red-600 hover:text-red-900 disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="pagination && pagination.last_page > 1" class="mt-6 flex justify-center gap-2">
                <button
                    @click="changePage(pagination.current_page - 1)"
                    :disabled="pagination.current_page === 1 || loading"
                    class="px-4 py-2 border rounded disabled:opacity-50"
                >
                    Previous
                </button>
                <span class="px-4 py-2">
                    Page {{ pagination.current_page }} of {{ pagination.last_page }}
                </span>
                <button
                    @click="changePage(pagination.current_page + 1)"
                    :disabled="pagination.current_page === pagination.last_page || loading"
                    class="px-4 py-2 border rounded disabled:opacity-50"
                >
                    Next
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { storeToRefs } from 'pinia';
import { useBlogStore } from '../../stores/blog';
import { useAlertStore } from '../../stores/alert';

const router = useRouter();
const blogStore = useBlogStore();
const alertStore = useAlertStore();

const { blogs, loading, pagination } = storeToRefs(blogStore);
const actionLoading = ref(false);
const deletingId = ref(null);

const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const changePage = async (page) => {
    if (page < 1 || page > pagination.value.last_page) return;
    await blogStore.fetchBlogs(page);
};

const toggleStatus = async (blog) => {
    if (actionLoading.value) return;
    
    actionLoading.value = true;
    try {
        const newStatus = blog.status === 'published' ? 'draft' : 'published';
        await blogStore.toggleStatus(blog.id, newStatus);
        alertStore.success(`Blog ${newStatus === 'published' ? 'published' : 'unpublished'} successfully`);
        await blogStore.fetchBlogs(pagination.value.current_page);
    } catch (error) {
        alertStore.error(error.response?.data?.message || 'Failed to update blog status');
    } finally {
        actionLoading.value = false;
    }
};

const confirmDelete = (blog) => {
    if (confirm(`Are you sure you want to delete "${blog.title}"? This action cannot be undone.`)) {
        deleteBlog(blog.id);
    }
};

const deleteBlog = async (id) => {
    if (actionLoading.value) return;
    
    actionLoading.value = true;
    deletingId.value = id;
    try {
        await blogStore.deleteBlog(id);
        alertStore.success('Blog deleted successfully');
        await blogStore.fetchBlogs(pagination.value.current_page);
    } catch (error) {
        alertStore.error(error.response?.data?.message || 'Failed to delete blog');
    } finally {
        actionLoading.value = false;
        deletingId.value = null;
    }
};

onMounted(() => {
    blogStore.fetchBlogs();
});
</script>
