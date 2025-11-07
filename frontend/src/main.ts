import { createPinia } from 'pinia';
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate';
import { createApp } from 'vue';

import api from '@/api/base.ts';
import { requestUse, responseUse } from '@/api/interseptors.ts';
import { useAuthStore } from '@/store/AuthStore.ts';

import App from './App.vue';
import './assets/css/tailwind.css';
import './assets/scss/main.scss';
import router from './router';

const app = createApp(App);
const pinia = createPinia();
pinia.use(piniaPluginPersistedstate);

app.use(pinia);
app.use(router);
app.mount('#app');

const store = useAuthStore();

api.interceptors.request.use((config) => requestUse(config, store));

api.interceptors.response.use(
    (response) => response,
    async (error) => responseUse(error, store)
);
