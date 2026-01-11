import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import AlertToast from './components/AlertToast.vue';
import { useAuthStore } from './stores/auth';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);
app.component('AlertToast', AlertToast);

// Initialize auth on app start
const authStore = useAuthStore();
authStore.initializeAuth();

app.mount('#app');