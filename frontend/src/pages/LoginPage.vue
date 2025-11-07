<template>
    <div class="flex min-h-screen w-full items-center justify-center bg-background p-4">
        <div class="flex w-full max-w-sm flex-col items-center gap-y-8">
            <AppLogoWithTitle />
            <LoginForm :is-loading="store.isLoading" :error="store.error" @submit="login" @clear-error="clearError" />
        </div>
    </div>
</template>

<script setup lang="ts">
import type { LoginPayload } from '@common/types/auth/loginPayload.ts';

import AppLogoWithTitle from '@/assets/icons/AppLogoWithTitle.vue';
import LoginForm from '@/components/forms/LoginForm.vue';
import { useAuthStore } from '@/store/AuthStore.ts';

const store = useAuthStore();

const login = (values: LoginPayload) => {
    store.login(values).catch((error: unknown) => {
        console.log(error);
    });
};

const clearError = () => {
    store.error = '';
};
</script>
