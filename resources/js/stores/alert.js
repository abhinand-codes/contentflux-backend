import { defineStore } from 'pinia';

export const useAlertStore = defineStore('alert', {
    state: () => ({
        alerts: [],
        timeout: 5000,
    }),

    actions: {
        success(message) {
            this.addAlert('success', message);
        },

        error(message) {
            this.addAlert('error', message);
        },

        warning(message) {
            this.addAlert('warning', message);
        },

        info(message) {
            this.addAlert('info', message);
        },

        addAlert(type, message) {
            const id = Date.now() + Math.random();
            const alert = { id, type, message };
            
            this.alerts.push(alert);

            setTimeout(() => {
                this.removeAlert(id);
            }, this.timeout);
        },

        removeAlert(id) {
            const index = this.alerts.findIndex(alert => alert.id === id);
            if (index > -1) {
                this.alerts.splice(index, 1);
            }
        },

        clear() {
            this.alerts = [];
        },
    },
});
