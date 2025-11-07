<template>
    <div v-if="store.currentExercise" class="exercise__container">
        <h1 class="exercise__title">{{ store.currentExercise?.name }}</h1>

        <ExerciseQuestions
            v-if="store.currentExercise"
            v-model="answers"
            :type="store.currentExercise.type"
            :questions="questions"
        />

        <div class="exercise__button-row">
            <LUButton variant="default" size="lg" class="mt-6 w-fit" @click="goBack">Назад</LUButton>
            <LUButton variant="default" size="lg" class="mt-6 w-fit" @click="submitAnswers">Отправить</LUButton>
        </div>
    </div>

    <div v-else-if="store.isLoading" class="exercise__container">
        <ExerciseSkeleton />
    </div>

    <div v-else-if="store.error">
        {{ store.error }}
    </div>
</template>

<script setup lang="ts">
import type { AnswerValue } from '@common/types/exercise/answerOption.ts';
import type { TaskExercise, TestExercise } from '@common/types/exercise/exercise';
import ExerciseQuestions from '@components/exercise/ExerciseQuestions.vue';
import ExerciseSkeleton from '@components/exercise/ExerciseSkeleton.vue';
import { computed, onMounted, reactive } from 'vue';
import { onBeforeRouteUpdate, useRouter } from 'vue-router';

import { LUButton } from '@/components/lu';
import { useExerciseStore } from '@/store/ExerciseStore.ts';

const props = defineProps<{
    id: string;
}>();

const router = useRouter();
const store = useExerciseStore();

const questions = computed(() => {
    const { currentExercise } = store;
    if (!currentExercise) return [];

    if (currentExercise.type === 'TEST') {
        return (currentExercise as TestExercise).testQuestions;
    }
    if (currentExercise.type === 'TASK') {
        return (currentExercise as TaskExercise).taskQuestions;
    }
    return [];
});

onMounted(() => {
    store.fetchExerciseById(Number(props.id));
});

onBeforeRouteUpdate((to, from) => {
    if (to.params.id !== from.params.id) {
        store.fetchExerciseById(Number(to.params.id));
    }
});

const answers = reactive<Record<number, AnswerValue>>({});

const goBack = () => {
    router.go(-1);
};
const submitAnswers = () => {
    console.log(answers);
};
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins' as *;

.exercise__container {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: rem(16px) rem(20px) rem(16px) 0;
    margin: 2rem auto;
    max-width: 800px;
    width: 100%;
    text-align: left;
}

.exercise__title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.exercise__task-title {
    margin-bottom: 2rem;
}

.exercise__button-row {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
}
</style>
