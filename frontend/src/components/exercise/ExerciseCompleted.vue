<template>
    <div class="exercise__results">
        <div class="results__header">
            <div class="results__score">
                <span class="score__label">Итоговый балл:</span>
                <span class="score__value">{{ exerciseRun.resultScore }} / 10</span>
            </div>
        </div>

        <ExerciseQuestions
            v-model="model"
            :type="exercise.type"
            :questions="questions"
            :readonly="true"
            :answers="exerciseRun.responses"
            :is-admin="isAdmin"
        />

        <div
            v-if="exercise.type === EXERCISE_TYPES.TASK && exerciseRun?.taskResponses?.[0]?.comment"
            class="exercise-comment"
        >
            <span class="comment-label">Комментарий проверяющего:</span>
            <p class="comment-value">{{ exerciseRun.taskResponses[0].comment }}</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import ExerciseQuestions from '@components/exercise/ExerciseQuestions.vue';

defineProps<{
    exercise: any;
    exerciseRun: any;
    questions: any[];
    isAdmin: boolean;
    isLoading?: boolean;
}>();

const model = defineModel<Record<number, any>>({ required: true });
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins' as *;

.exercise__results {
    margin-bottom: 2rem;
}

.results__header {
    margin-bottom: 2rem;
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
}

.results__score {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.score__label {
    font-weight: 500;
    color: #6c757d;
}

.score__value {
    font-size: 1.125rem;
    font-weight: 600;
    color: #28a745;
}

.exercise-comment {
    margin-bottom: 1rem;
    padding: 1rem;
    background-color: #f8f9fa;
    border-left: 4px solid var(--color-sidebar-primary);
    border-radius: 0.25rem;
}

.comment-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
}

.comment-value {
    color: #495057;
}
</style>
