<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <h1 class="text-xl font-bold text-gray-900">ContentFlux Admin</h1>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <router-link
                                to="/admin/dashboard"
                                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                active-class="border-blue-500 text-gray-900"
                            >
                                Dashboard
                            </router-link>
                            <router-link
                                to="/admin/blogs"
                                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                active-class="border-blue-500 text-gray-900"
                            >
                                Blogs
                            </router-link>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="text-sm text-gray-700 mr-4">{{ user?.name }}</span>
                        <button
                            @click="handleLogout"
                            class="text-gray-500 hover:text-gray-700 px-3 py-2 text-sm font-medium"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <router-view />
        </main>
    </div>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useAlertStore } from '../stores/alert';

const router = useRouter();
const authStore = useAuthStore();
const alertStore = useAlertStore();

const { user } = storeToRefs(authStore);

const handleLogout = () => {
    authStore.logout();
    alertStore.success('Logged out successfully');
    router.push('/login');
};
</script>
