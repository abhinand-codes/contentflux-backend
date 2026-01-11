import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useAlertStore } from '../stores/alert';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: () => import('../views/Login.vue'),
        meta: { guest: true },
    },
    {
        path: '/admin',
        component: () => import('../layouts/AdminLayout.vue'),
        meta: { requiresAuth: true, requiresAdmin: true },
        children: [
            {
                path: 'dashboard',
                name: 'admin-dashboard',
                component: () => import('../components/admin/Dashboard.vue'),
            },
            {
                path: 'blogs',
                name: 'admin-blogs',
                component: () => import('../components/admin/BlogList.vue'),
            },
            {
                path: 'blogs/create',
                name: 'admin-blogs-create',
                component: () => import('../components/admin/BlogForm.vue'),
            },
            {
                path: 'blogs/:id/edit',
                name: 'admin-blogs-edit',
                component: () => import('../components/admin/BlogForm.vue'),
            },
        ],
    },
    {
        path: '/',
        redirect: '/admin/dashboard',
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();
    const alertStore = useAlertStore();

    // Initialize auth if token exists
    if (!authStore.user && authStore.token) {
        try {
            await authStore.fetchUser();
        } catch (error) {
            authStore.logout();
        }
    }

    // Check if route requires authentication
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        alertStore.error('Please login to continue');
        next('/login');
        return;
    }

    // Check if route requires admin
    if (to.meta.requiresAdmin && !authStore.isAdmin) {
        alertStore.error('Access denied. Admin privileges required.');
        next('/login');
        return;
    }

    // Redirect admin away from user routes
    if (authStore.isAdmin && to.path.startsWith('/user')) {
        next('/admin/dashboard');
        return;
    }

    // Redirect authenticated users away from guest routes
    if (to.meta.guest && authStore.isAuthenticated) {
        if (authStore.isAdmin) {
            next('/admin/dashboard');
        } else {
            next('/');
        }
        return;
    }

    // Handle token expiry
    if (authStore.isAuthenticated) {
        // Set up axios interceptor for 401 errors
        const { default: axios } = await import('axios');
        axios.interceptors.response.use(
            (response) => response,
            (error) => {
                if (error.response?.status === 401) {
                    authStore.logout();
                    alertStore.error('Session expired. Please login again.');
                    router.push('/login');
                }
                return Promise.reject(error);
            }
        );
    }

    next();
});

export default router;
