<template>
    <div class="exercise__form">
        <ExerciseQuestions
            v-model="model"
            :type="exercise.type"
            :questions="questions"
            :readonly="false"
            :answers="exerciseRun.responses"
            :is-admin="isAdmin"
        />

        <div class="exercise__button-row">
            <LUButton variant="outline" size="lg" :disabled="isLoading" @click="$emit('save')"> Сохранить </LUButton>

            <LUButton variant="default" size="lg" :disabled="isLoading || !hasAnswers" @click="$emit('submit')">
                Отправить
            </LUButton>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { Exercise } from '@common/types/exercise/exercise.ts';
import type { ExerciseRun } from '@common/types/exercise/exerciseRun.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import ExerciseQuestions from '@components/exercise/ExerciseQuestions.vue';
import { computed } from 'vue';

import { LUButton } from '@/components/lu';

const props = defineProps<{
    exercise: Exercise;
    exerciseRun: ExerciseRun;
    questions: TestQuestion[] | TaskQuestion[];
    isAdmin: boolean;
    isLoading?: boolean;
}>();

defineEmits<{
    save: [];
    submit: [];
}>();

const model = defineModel<Record<number, any>>({ required: true });

const hasAnswers = computed(() => {
    if (!props.questions || props.questions.length === 0) return false;
    return props.questions.every((q) => {
        const value = model.value[q.id];
        if (props.exercise.type === 'TEST' && 'type' in q) {
            if (q.type === 'INPUT') return typeof value === 'string' && value.trim().length > 0;
            if (q.type === 'RADIO') return typeof value === 'number' || typeof value === 'string';
            if (q.type === 'CHECKBOX') return Array.isArray(value) && value.length > 0;
        }
        if (props.exercise.type === 'TASK') {
            return typeof value === 'string' && value.trim().length > 0;
        }
        return false;
    });
});
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins' as *;

.exercise__form {
    margin-bottom: 2rem;
}

.exercise__button-row {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--color-amber-50);
}

@media (max-width: 768px) {
    .exercise__button-row {
        flex-direction: column;
        gap: 1rem;
        margin-top: 1rem;
        padding-top: 1rem;
    }

    .exercise__button-row button {
        width: 100%;
    }
}
</style>
