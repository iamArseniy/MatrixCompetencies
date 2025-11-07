<template>
    <div>
        <LURadioGroup v-model="radioAnswer" class="question__radio-group" :disabled="readonly">
            <div v-for="option in question.answerOptions" :key="option.id" class="question__radio-item">
                <LURadioGroupItem :id="getOptionId(option.id)" :value="option.id" :disabled="readonly" />
                <label class="max-sm:text-sm" :for="getOptionId(option.id)">{{ option.text }}</label>
            </div>
        </LURadioGroup>
    </div>
</template>

<script setup lang="ts">
import { LURadioGroup, LURadioGroupItem } from '@lu';

import type { TestQuestion } from '@/common/types/exercise/question.ts';

const props = defineProps<{
    question: TestQuestion;
    readonly?: boolean;
}>();

const radioAnswer = defineModel<number | null>({ default: null });

const getOptionId = (optionId: number) => {
    return `question-${props.question.id}-option-${optionId}`;
};
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins';

.question__radio-group {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.question__radio-item {
    @include mixins.flex-center-x;
}
</style>