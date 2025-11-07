<template>
    <div class="exercise-title__container">
        <ExerciseTitleSkeleton v-if="store.isLoading" />

        <ExerciseTitle
            v-else-if="store.exercise"
            :exercise="store.exercise"
            :error="store.error?.response?.data?.message"
            :exercise-run="store.exerciseRun"
            :status="store.exerciseRun?.status"
            @start="handleStart"
            @continue="handleView"
            @view="handleView"
        />
    </div>
</template>

<script setup lang="ts">
import ExerciseTitle from '@components/exercise/ExerciseTitle.vue';
import ExerciseTitleSkeleton from '@components/exercise/ExerciseTitleSkeleton.vue';
import { onMounted } from 'vue';
import { onBeforeRouteUpdate, useRoute } from 'vue-router';

import router from '@/router';
import { useAuthStore } from '@/store/AuthStore.ts';
import { useExerciseRunStore } from '@/store/ExerciseRunStore.ts';

const store = useExerciseRunStore();
const userStore = useAuthStore();
const route = useRoute();

const fetchData = async (exerciseId: number) => {
    try {
        await store.fetchExerciseTitle(userStore.user.id, exerciseId);
    } catch (err) {
        console.error('Ошибка при загрузке упражнения:', err);
    }
};

onMounted(() => {
    fetchData(Number(route.params.id));
});

onBeforeRouteUpdate((to) => {
    if (to.params.id !== route.params.id) {
        fetchData(Number(to.params.id));
    }
});

const handleStart = async () => {
    if (!store.exercise) {
        return;
    }
    const newRun = await store.startExerciseRun(store.exercise.id);
    if (newRun) {
        await router.push(`/exercise-runs/${newRun.id}`);
    }
};

const handleView = () => {
    const runId = store.exerciseRun?.id ?? store.exercise?.latestRun?.id;
    if (runId) {
        router.push(`/exercise-runs/${runId}`);
    }
};
</script>

<style lang="scss" scoped>
.exercise-title__container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    width: 100%;
    padding: 0 3rem 0 0;
    margin: 0 0 0 1.5rem;
}
.error-message {
    text-align: center;
}
</style>
