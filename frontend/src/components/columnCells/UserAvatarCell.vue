<template>
    <ProfileAvatar :user="data" :size="40" :border="6" />
</template>

<script setup lang="ts">
import type { User } from '@/common/types/user/user';
import ProfileAvatar from '@/components/profile/ProfileAvatar.vue';

defineProps<{
    data: User;
}>();
</script>
