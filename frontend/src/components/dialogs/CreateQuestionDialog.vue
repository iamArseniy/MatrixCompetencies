<template>
    <BaseDialog
        :open="isOpen"
        :text="{ title: formTitle }"
        :validity-state="{ isSubmitting, formId, isValid }"
        @cancel="handleCancel"
    >
        <CreateQuestionForm
            :is-opened-from-pool="props.options.isOpenedFromPool"
            :question-id="props.selectedItem?.id"
            :selected-item="props.selectedItem"
            :form-id="formId"
            @submit="(formData) => $emit('submit', formData)"
            @is-valid="isValid = $event"
        ></CreateQuestionForm>
    </BaseDialog>
</template>

<script setup lang="ts">
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { ExercisePool } from '@common/types/pool/exercisePool.ts';
import type { Skill } from '@common/types/skill/admin/skills.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import CreateQuestionForm from '@components/forms/CreateQuestionForm.vue';
import { computed, onMounted, ref, watch } from 'vue';

import BaseDialog from '@/components/dialogs/BaseDialog.vue';
import { useCompetencyStore } from '@/store/CompetencyStore.ts';

interface QuestionType {
    id: number;
    value: string;
    label: string;
}

interface Answer {
    body: string | number;
}

const props = withDefaults(
    defineProps<{
        id: number;
        isSubmitting?: boolean;
        selectedItem?: ExercisePool;
        options?: {
            isOpenedFromPool?: boolean;
        };
    }>(),
    {
        isSubmitting: false,
        options: () => ({
            isOpenedFromPool: false,
        }),
    }
);

const emit = defineEmits<{
    submit: [payload: TestQuestion];
}>();

const isOpen = defineModel<boolean>('open', { required: false });
type Nullable<T> = T | null;

const DEFAULT_ANSWER = 'Ваш вариант ответа';
const selectedCompetency = ref<SelectOption | null>(null);
const selectedSkill = ref<SelectOption | null>(null);

const formId = 'question-form';
const formTitle = ref<string>(props.selectedItem ? 'Редактирование вопроса' : 'Создание вопроса');
const isValid = ref(false);

const competencyStore = useCompetencyStore();
const competencySkills = computed(() => {
    if (!selectedCompetency.value) return [];

    const competency = competencyStore.competenciesWithoutPagination.find(
        (c) => c.id === selectedCompetency?.value.value
    );

    return competency ? competency?.skills.map((s: Skill) => ({ value: s.id, label: s.name })) : [];
});

onMounted(async () => {
    await competencyStore.fetchAllCompetencies();
});

watch(selectedCompetency, () => {
    selectedSkill.value = null;
});

const handleCancel = () => {
    isOpen.value = false;
};

// const handleFormSubmit = (formData: object) => {
//     useSubmit(props.selectedItem, formData, emit);
// };
</script>

<style scoped>
* {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

textarea {
    overflow-wrap: break-word;
    word-break: break-all;
}

@media (max-width: 430px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    textarea {
        max-height: 0px;
        max-width: 100%;
        overflow-wrap: break-word;
        word-break: break-all;
    }
    img {
        display: none;
    }
    .scroll {
        max-height: 60px;
    }
    .image-buttons {
        width: 100%;
        max-width: 100%;
        align-items: center;
    }
    span {
        max-width: 170px;
    }
    .dialog {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .dropdown-lists {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
}
</style>
