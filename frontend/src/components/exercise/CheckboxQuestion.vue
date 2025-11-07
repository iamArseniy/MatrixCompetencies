<template>
    <div class="question__checkbox-group">
        <CustomCheckbox
            v-for="option in question.answerOptions"
            :key="option.id"
            v-model="selectedAnswers"
            :value="option.id"
            class="question__checkbox-item"
            :disabled="readonly"
        >
            <span class="max-sm:text-sm">{{ option.text }}</span>
        </CustomCheckbox>
    </div>
</template>

<script setup lang="ts">
import type { TestQuestion } from '@/common/types/exercise/question.ts';
import CustomCheckbox from '@/components/exercise/CustomCheckbox.vue';

defineProps<{
    question: TestQuestion;
    readonly?: boolean;
}>();

const selectedAnswers = defineModel<number[]>({ default: () => [] });
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins';

.question__checkbox-group {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}
</style>
