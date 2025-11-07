<template>
    <div>
        <div v-for="(q, idx) in questions" :key="q.id" class="question-wrapper">
            <h3 class="question-title">{{ type === EXERCISE_TYPES.TEST ? idx + 1 + '. ' : '' }}{{ q.text }}</h3>

            <div v-if="q.image" class="question-image">
                <img :src="q.image" :alt="`Изображение для вопроса ${idx + 1}`" />
            </div>

            <p v-if="q.hint" class="question-hint">Подсказка: {{ q.hint }}</p>

            <component
                :is="getQuestionComponent(type, q)"
                v-model="model[q.id]"
                :question="q"
                :readonly="readonly"
                :answers="answers"
            />

            <div
                v-if="readonly && getQuestionCorrectness(q) !== null"
                class="answer-status"
                :class="{
                    'answer-status--correct': getQuestionCorrectness(q) === true,
                    'answer-status--wrong': getQuestionCorrectness(q) === false,
                }"
            >
                <span class="answer-status__icon">
                    <Check v-if="getQuestionCorrectness(q)" size="20" stroke-width="2.5" />
                    <X v-else size="20" stroke-width="2.5" />
                </span>
                <span class="answer-status__text">
                    {{ getQuestionCorrectness(q) ? 'Верно' : 'Неверно' }}
                </span>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { TaskResponse, TestResponse } from '@common/types/exercise/exerciseResponse.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import { Check } from 'lucide-vue-next';
import { X } from 'lucide-vue-next';
import { defineAsyncComponent } from 'vue';
import type { Component } from 'vue';

const model = defineModel<Record<number, any>>({ required: true });

const props = defineProps<{
    type: string;
    questions: TestQuestion[] | TaskQuestion[] | undefined;
    modelValue?: Record<number, any>;
    answers?: TestResponse[] | TaskResponse[];
    readonly?: boolean;
    isAdmin?: boolean;
}>();

const componentsMap = {
    [EXERCISE_TYPES.TEST]: {
        INPUT: defineAsyncComponent(() => import('./InputQuestion.vue')),
        CHECKBOX: defineAsyncComponent(() => import('./CheckboxQuestion.vue')),
        RADIO: defineAsyncComponent(() => import('./RadioQuestion.vue')),
    },
    [EXERCISE_TYPES.TASK]: {
        DEFAULT: defineAsyncComponent(() => import('./TaskQuestion.vue')),
    },
} as Record<string, Record<string, Component>>;

const getQuestionComponent = (exerciseType: string, question: TestQuestion | TaskQuestion): Component | null => {
    if (exerciseType === EXERCISE_TYPES.TASK) {
        return componentsMap[exerciseType].DEFAULT;
    }

    if (exerciseType === EXERCISE_TYPES.TEST && 'type' in question) {
        const questionType = question.type;
        return componentsMap[exerciseType][questionType] ?? null;
    }

    return null;
};

const getQuestionCorrectness = (question: TestQuestion | TaskQuestion) => {
    if (!props.answers) return null;

    const response = props.answers.find((resp) =>
        'testQuestion' in resp ? resp.testQuestion.id === question.id : resp.taskQuestion.id === question.id
    );

    if (response?.score === 1) return true;
    if (response?.score === 0) return false;

    return null;
};
</script>

<style scoped>
.question-wrapper {
    margin-bottom: 1rem;
    padding: 1rem;
    border: 1px solid #e0e0e0;
    border-radius: 0.5rem;
}

.question-title {
    font-weight: 600;
    margin-bottom: 1rem;
}

.question-image img {
    max-width: 100%;
    border-radius: 0.25rem;
    margin-bottom: 0.5rem;
}

.question-hint {
    font-size: 0.875rem;
    color: var(--color-muted-foreground);
    margin-bottom: 1rem;
}

.answer-status {
    margin-top: 1rem;
    padding: 0.5rem 1rem;
    border-radius: 0.65rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    width: fit-content;
}

.answer-status--correct {
    background-color: var(--color-green-100);
    color: var(--color-green-800);
}

.answer-status--wrong {
    background-color: var(--color-red-100);
    color: var(--color-red-800);
}
</style>
