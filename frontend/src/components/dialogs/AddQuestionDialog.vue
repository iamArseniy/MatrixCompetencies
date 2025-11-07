<template>
    <BaseDialog
        :open="isOpen"
        :text="{ title: `Выберите вопрос`, submit: `Добавить` }"
        :validity-state="{ isSubmitting: false, formId, isValid: true }"
        @cancel="handleCancel"
    >
        <form :id="formId" @submit.prevent="handleSubmit">
            <MultiSelect
                :value="selectedQuestions"
                :options="props.questions"
                label="Вопросы у навыка"
                trigger-label="Выберите вопросы..."
                search-placeholder="Поиск вопросов..."
                empty-message="У этого навыка нет вопросов."
                empty-search-message="Вопрос не найден."
                @change="handleQuestionChange"
            />
        </form>
    </BaseDialog>
</template>

<script setup lang="ts">
import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import MultiSelect from '@components/MultiSelect.vue';
import { ref, watch } from 'vue';

import BaseDialog from '@/components/dialogs/BaseDialog.vue';

const isOpen = defineModel<boolean>('isOpen', { default: false });
const selectedQuestions = ref<SelectOption[]>([]);
const formId = 'add-question-dialog';

const props = defineProps<{
    questions: Array<SelectOption>;
}>();

// const emit = defineEmits<{
//     (e: 'update:selectedQuestions', value: SelectOption[]): void;
//     (e: 'submit', value: SelectOption[]): void;
// }>();
const emit = defineEmits<{
    (e: 'submit', questions: SelectOption[]): void;
}>();
const clearForm = () => {
    selectedQuestions.value = [];
};

const handleCancel = () => {
    clearForm();
    isOpen.value = false;
};

const handleSubmit = () => {
    emit('submit', selectedQuestions.value);
    clearForm();
    isOpen.value = false;
};

// watch(selectedQuestions, (val) => {
//     emit('update:selectedQuestions', val);
// });

const handleQuestionChange = (newSelection: SelectOption[]) => {
    selectedQuestions.value = newSelection;
};
</script>

<style scoped>
* {
    font-size: 1.125rem;
    line-height: 1.75rem;
}
.add-question-dialog__tags-input-item {
    overflow-wrap: break-word;
    word-break: break-all;
}
@media (max-width: 430px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    .add-question-dialog__tags-input-item {
        max-width: 200px;
    }
}
</style>
