<template>
    <BaseDialog
        :open="open"
        :text="{ title }"
        :validity-state="{ isSubmitting, formId, isValid }"
        @cancel="handleCancel"
    >
        <CompetencyForm
            :initial-data="selectedItem"
            :is-loading="store.isOptionsLoading"
            :options="options"
            :form-id="formId"
            @submit="handleFormSubmit"
            @is-valid="isValid = $event"
        />
    </BaseDialog>
</template>

<script setup lang="ts">
import type { Competency } from '@common/types/competency/competency.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import CompetencyForm from '@components/forms/CompetencyForm.vue';
import { computed, ref } from 'vue';

import { useCompetencyStore } from '@/store/CompetencyStore.ts';

const store = useCompetencyStore();

const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    selectedItem?: Competency | null;
    options: {
        competencyGroup: SelectOption[];
        groupId?: number;
        groupName?: string;
    };
}>();

const emit = defineEmits<{
    submit: [payload: Competency];
    cancel: [];
}>();

const formId = 'competency-form';
const title = computed(() => (props.selectedItem ? 'Редактировать компетенцию' : 'Создать компетенцию'));
const isValid = ref(false);

const handleFormSubmit = (formData: object) => {
    emit('submit', formData as Competency);
};

const handleCancel = () => {
    emit('cancel');
};
</script>
