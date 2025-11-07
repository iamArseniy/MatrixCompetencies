<template>
    <div>
        <div v-for="(q, idx) in props.questions" :key="q.id" class="question-wrapper">
            <h2 class="question-title">{{ type === EXERCISE_TYPES.TEST ? idx + 1 + '. ' : '' }}{{ q.text }}</h2>

            <div v-if="q.image" class="question-image">
                <img :src="q.image" :alt="`Изображение для вопроса ${idx + 1}`" />
            </div>

            <p v-if="q.hint" class="question-hint">Подсказка: {{ q.hint }}</p>

            <component :is="getQuestionComponent(type, q.type)" v-model="model[q.id]" :question="q" :readonly="true" />
            <div class="flex gap-2 mt-2">
                <LUButton @click="deleteFromThisTest(idx)"><Trash /></LUButton>
                <LUButton @click="replaceQuestion(idx)">Заменить</LUButton>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { EXERCISE_TYPES, type ExerciseType } from '@common/consts/exerciseTypes.ts';
import type { AnswerValue } from '@common/types/exercise/answerOption.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import LUButton from '@components/lu/LUButton.vue';
import { Pencil, Trash } from 'lucide-vue-next';
import { defineAsyncComponent } from 'vue';
import type { Component } from 'vue';
import { onMounted } from 'vue';

const model = defineModel<Record<number, AnswerValue>>({ required: true, default: () => ({}) });

const props = defineProps<{
    type: ExerciseType;
    questions: TestQuestion[];
}>();

const emit = defineEmits<{
    (e: 'delete-question' | 'replace-question', idx: number): void;
    // (e: 'replace-question', idx: number): void;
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

const getQuestionComponent = (type: string, questionType?: string): Component | null => {
    if (type === EXERCISE_TYPES.TASK) {
        return componentsMap[type].DEFAULT;
    }
    return componentsMap[type][questionType ?? ''] ?? null;
};

onMounted(() => {
    for (const q of props.questions) {
        if (q.type === 'RADIO') {
            model.value[q.id] = q.answerOptions.find((opt) => opt.isCorrect)?.id ?? '';
        } else if (q.type === 'CHECKBOX') {
            model.value[q.id] = q.answerOptions.filter((opt) => opt.isCorrect).map((opt) => opt.id);
        } else if (q.type === 'INPUT') {
            model.value[q.id] = q.answerOptions[0]?.text ?? '';
        }
    }
});

const deleteFromThisTest = (idx: number) => {
    emit('delete-question', idx);
};
const replaceQuestion = (idx: number) => {
    emit('replace-question', idx);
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
    margin-bottom: 0.75rem;
}

.question-image img {
    max-width: 100%;
    border-radius: 0.25rem;
    margin-bottom: 0.5rem;
}

.question-hint {
    font-size: 0.875rem;
    color: #666;
    margin-bottom: 1rem;
}
</style>
