<template>
    <div class="p-6 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">
            {{ isEdit ? 'Edit Blog' : 'Create Blog' }}
        </h1>

        <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Title *
                </label>
                <input
                    id="title"
                    v-model="form.title"
                    type="text"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    :class="{ 'border-red-500': errors.title }"
                    :disabled="saving"
                />
                <p v-if="errors.title" class="mt-1 text-sm text-red-600">{{ errors.title }}</p>
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    Content *
                </label>
                <textarea
                    id="content"
                    v-model="form.content"
                    rows="10"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    :class="{ 'border-red-500': errors.content }"
                    :disabled="saving"
                ></textarea>
                <p v-if="errors.content" class="mt-1 text-sm text-red-600">{{ errors.content }}</p>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status *
                </label>
                <select
                    id="status"
                    v-model="form.status"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    :disabled="saving"
                >
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Image
                </label>
                <input
                    id="image"
                    type="file"
                    accept="image/*"
                    @change="handleImageChange"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    :disabled="saving"
                />
                <p v-if="errors.image" class="mt-1 text-sm text-red-600">{{ errors.image }}</p>
                <div v-if="form.imagePreview" class="mt-2">
                    <img :src="form.imagePreview" alt="Preview" class="max-w-xs rounded-lg" />
                </div>
                <div v-else-if="currentImage" class="mt-2">
                    <p class="text-sm text-gray-600">Current image:</p>
                    <img :src="currentImage" alt="Current" class="max-w-xs rounded-lg mt-1" />
                </div>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    :disabled="saving || !isFormValid"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="saving">Saving...</span>
                    <span v-else>{{ isEdit ? 'Update' : 'Create' }} Blog</span>
                </button>
                <router-link
                    to="/admin/blogs"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition"
                    :class="{ 'pointer-events-none opacity-50': saving }"
                >
                    Cancel
                </router-link>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { storeToRefs } from 'pinia';
import { useBlogStore } from '../../stores/blog';
import { useAlertStore } from '../../stores/alert';

const route = useRoute();
const router = useRouter();
const blogStore = useBlogStore();
const alertStore = useAlertStore();

const isEdit = computed(() => route.name === 'admin-blogs-edit');
const { loading, currentBlog } = storeToRefs(blogStore);

const saving = ref(false);
const errors = reactive({});
const currentImage = ref(null);

const form = reactive({
    title: '',
    content: '',
    status: 'draft',
    image: null,
    imagePreview: null,
});

const isFormValid = computed(() => {
    return form.title.trim() && form.content.trim();
});

const handleImageChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) {
            errors.image = 'Image size must be less than 5MB';
            return;
        }
        if (!file.type.startsWith('image/')) {
            errors.image = 'File must be an image';
            return;
        }
        errors.image = null;
        form.image = file;
        form.imagePreview = URL.createObjectURL(file);
    }
};

const validateForm = () => {
    errors.title = null;
    errors.content = null;
    errors.image = null;

    if (!form.title.trim()) {
        errors.title = 'Title is required';
    }
    if (!form.content.trim()) {
        errors.content = 'Content is required';
    }

    return !errors.title && !errors.content;
};

const handleSubmit = async () => {
    if (!validateForm() || saving.value) return;

    saving.value = true;
    try {
        if (isEdit.value) {
            await blogStore.updateBlog(route.params.id, form);
            alertStore.success('Blog updated successfully');
        } else {
            await blogStore.createBlog(form);
            alertStore.success('Blog created successfully');
        }
        router.push('/admin/blogs');
    } catch (error) {
        if (error.response?.status === 422) {
            const validationErrors = error.response.data.errors || {};
            Object.keys(validationErrors).forEach(key => {
                errors[key] = validationErrors[key][0];
            });
        } else {
            alertStore.error(error.response?.data?.message || 'Failed to save blog');
        }
    } finally {
        saving.value = false;
    }
};

onMounted(async () => {
    if (isEdit.value) {
        await blogStore.fetchBlog(route.params.id);
        if (currentBlog.value) {
            form.title = currentBlog.value.title;
            form.content = currentBlog.value.content;
            form.status = currentBlog.value.status;
            if (currentBlog.value.image_path) {
                currentImage.value = `/storage/${currentBlog.value.image_path}`;
            }
        }
    }
});
</script>
