<template>
    <div class="history-container">
        <h2 class="title text-foreground text-[22px] font-bold text-left">История прохождений</h2>
        <ExersiseHistoryTable :data="profileStore.exerciseHistoryUser" />
    </div>
</template>

<script setup lang="ts">
import ExersiseHistoryTable from '@components/ExersiseHistoryTable.vue';
import { onMounted } from 'vue';

import { useAuthStore } from '@/store/AuthStore.ts';
import { useProfileStore } from '@/store/ProfileStore.ts';

const profileStore = useProfileStore();
const auth = useAuthStore();

onMounted(() => {
    profileStore.getAllExerciseRunsForUser(auth.user.id);
});
</script>

<style scoped>
.history-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 20px;
}
.title {
    padding-bottom: 20px;
}
</style>
