<template>
    <div class="exercise-content">
        <component
            :is="currentComponent"
            v-model="model"
            :exercise="exercise"
            :exercise-run="exerciseRun"
            :questions="questions"
            :is-admin="isAdmin"
            :is-loading="isLoading"
            @save="emit('save')"
            @submit="emit('submit')"
            @evaluate="emit('evaluate', $event)"
        />
    </div>
</template>

<script setup lang="ts">
import type { AnswerValue } from '@common/types/exercise/answerOption.ts';
import type { Exercise } from '@common/types/exercise/exercise.ts';
import type { ExerciseRun } from '@common/types/exercise/exerciseRun.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import { type Component, computed, defineAsyncComponent } from 'vue';

const props = defineProps<{
    exercise: Exercise;
    exerciseRun: ExerciseRun;
    questions: TestQuestion[] | TaskQuestion[];
    isAdmin: boolean;
    isLoading?: boolean;
}>();

const emit = defineEmits<{
    save: [];
    submit: [];
    evaluate: [{ score: number; comment: string }];
}>();

const model = defineModel<Record<number, AnswerValue>>({ required: true });

const componentMap: Record<string, Component> = {
    COMPLETED: defineAsyncComponent(() => import('./ExerciseCompleted.vue')),
    INREVIEW: defineAsyncComponent(() => import('./ExerciseReview.vue')),
    INCOMPLETED: defineAsyncComponent(() => import('./ExerciseForm.vue')),
};

const currentComponent = computed(() => {
    return props.exerciseRun.status in componentMap ? componentMap[props.exerciseRun.status] : null;
});
</script>
