<template>
    <div class="exercise__review">
        <div class="review__header">
            <h2 class="review__title">Задание отправлено на проверку</h2>
            <p class="review__message">Ваш ответ отправлен тимлиду для проверки. Ожидайте результатов</p>
        </div>

        <ExerciseQuestions
            v-model="model"
            :type="exercise.type"
            :questions="questions"
            :readonly="true"
            :answers="exerciseRun.responses"
            :is-admin="isAdmin"
        />

        <div v-if="isAdmin && exercise.type === EXERCISE_TYPES.TASK" class="evaluate__panel">
            <div class="evaluate__row">
                <label class="evaluate__label">Оценка (от 1 до 10):</label>
                <input
                    v-model.number="evaluateScore"
                    type="number"
                    min="1"
                    max="10"
                    class="evaluate__input"
                    @input="validateScore"
                />
            </div>
            <div class="evaluate__row">
                <label class="evaluate__label">Комментарий:</label>
                <textarea
                    v-model="evaluateComment"
                    rows="3"
                    class="evaluate__textarea"
                    placeholder="Комментарий к оценке"
                />
            </div>
            <div class="evaluate__actions">
                <LUButton variant="default" size="lg" :disabled="isLoading || !isScoreValid" @click="submitEvaluation">
                    Выставить оценку
                </LUButton>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { Exercise } from '@common/types/exercise/exercise.ts';
import type { ExerciseRun } from '@common/types/exercise/exerciseRun.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import ExerciseQuestions from '@components/exercise/ExerciseQuestions.vue';
import { ref } from 'vue';

import { LUButton } from '@/components/lu';

defineProps<{
    exercise: Exercise;
    exerciseRun: ExerciseRun;
    questions: TestQuestion[] | TaskQuestion[];
    isAdmin: boolean;
    isLoading?: boolean;
}>();

const emit = defineEmits<{ evaluate: [{ score: number; comment: string }] }>();

const model = defineModel<Record<number, any>>({ required: true });
const evaluateScore = ref<number | null>(null);
const evaluateComment = ref<string | null>('');
const isScoreValid = ref(false);
const validateScore = () => {
    isScoreValid.value = evaluateScore.value !== null && evaluateScore.value >= 1 && evaluateScore.value <= 10;
};

const submitEvaluation = () => {
    if (!isScoreValid.value) return;
    emit('evaluate', { score: Number(evaluateScore.value), comment: evaluateComment.value.trim() || '' });
};
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins' as *;

.exercise__review {
    margin-bottom: 2rem;
}

.review__header {
    margin-bottom: 2rem;
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
}

.review__title {
    font-size: 1.25rem;
    font-weight: 600;
}

.review__message {
    color: #6c757d;
    line-height: 1.5;
}

.evaluate__panel {
    margin-top: 1.5rem;
    padding: 1rem;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background: var(--color-muted);
}

.evaluate__row {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.evaluate__label {
    font-weight: 600;
    color: var(--color-primary);
}

.evaluate__input,
.evaluate__textarea {
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 0.5rem 0.75rem;
    font-size: 0.95rem;
}

.evaluate__textarea {
    min-height: 80px;
    resize: vertical;
}

.evaluate__actions {
    display: flex;
    justify-content: flex-end;
}
</style>
