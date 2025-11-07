<template>
    <LUAvatar class="user-photo" :style="avatarStyle">
        <LUAvatarImage :src="user.image" class="object-cover" alt="CN" />
        <LUAvatarFallback class="rounded-lg"> {{ initials }} </LUAvatarFallback>
    </LUAvatar>
</template>
<script setup lang="ts">
import type { IUser } from '@common/types/IUser.ts';
import LUAvatar from '@components/lu/avatar/LUAvatar.vue';
import LUAvatarFallback from '@components/lu/avatar/LUAvatarFallback.vue';
import LUAvatarImage from '@components/lu/avatar/LUAvatarImage.vue';
import { computed } from 'vue';

const props = defineProps<{
    user: IUser;
    size?: number;
    border?: number;
}>();

const initials = computed(() => props.user.lastName[0] + props.user.firstName[0]);

const avatarStyle = computed(() => ({
    width: props.size ? `${props.size}px` : '120px',
    height: props.size ? `${props.size}px` : '120px',
    borderRadius: props.border ? `${props.border}px` : '',
}));
</script>

<style scoped>
.user-photo {
    display: flex;
    justify-content: center;
    align-items: center;
    color: #706e6e;
}
</style>
