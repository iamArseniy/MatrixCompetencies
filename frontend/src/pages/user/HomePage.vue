<template>
    <div class="flex justify-center items-center w-lvw h-lvh text-xl">
        <LUAvatar class="h-30 w-30 rounded-lg">
            <LUAvatarImage :src="store.user.image" alt="CN" />
            <LUAvatarFallback class="rounded-lg"> CN </LUAvatarFallback>
        </LUAvatar>
        <div>
            <p>{{ store.user.firstName }}</p>
            <p>{{ store.user.position }}</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { LUAvatar, LUAvatarFallback, LUAvatarImage } from '@lu';
import { ref } from 'vue';

import UsersApi from '@/api/requests/users.ts';
import { useAuthStore } from '@/store/AuthStore.ts';

const data = ref();
const store = useAuthStore();
const test = async () => {
    const res = await UsersApi.getUsers();
    data.value = res.data;
};
test();
</script>
