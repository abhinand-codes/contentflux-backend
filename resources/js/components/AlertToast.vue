<template>
    <div class="fixed top-4 right-4 z-50 space-y-2">
        <transition-group name="alert" tag="div">
            <div
                v-for="alert in alerts"
                :key="alert.id"
                :class="[
                    'px-4 py-3 rounded-lg shadow-lg min-w-[300px] flex items-center justify-between',
                    alertClasses[alert.type]
                ]"
            >
                <div class="flex items-center gap-2">
                    <span v-if="alert.type === 'success'">✓</span>
                    <span v-else-if="alert.type === 'error'">✕</span>
                    <span v-else-if="alert.type === 'warning'">⚠</span>
                    <span v-else>ℹ</span>
                    <span>{{ alert.message }}</span>
                </div>
                <button
                    @click="removeAlert(alert.id)"
                    class="ml-4 text-current opacity-70 hover:opacity-100"
                >
                    ✕
                </button>
            </div>
        </transition-group>
    </div>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useAlertStore } from '../stores/alert';

const alertStore = useAlertStore();
const { alerts } = storeToRefs(alertStore);
const { removeAlert } = alertStore;

const alertClasses = {
    success: 'bg-green-500 text-white',
    error: 'bg-red-500 text-white',
    warning: 'bg-yellow-500 text-white',
    info: 'bg-blue-500 text-white',
};
</script>

<style scoped>
.alert-enter-active,
.alert-leave-active {
    transition: all 0.3s ease;
}

.alert-enter-from {
    opacity: 0;
    transform: translateX(100%);
}

.alert-leave-to {
    opacity: 0;
    transform: translateX(100%);
}
</style>
