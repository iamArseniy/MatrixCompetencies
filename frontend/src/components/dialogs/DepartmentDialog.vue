<template>
    <BaseDialog :open="open" :text="{ title }" :validity-state="{ isSubmitting, formId, isValid }">
        <DepartmentForm
            :is-loading="store.isOptionsLoading"
            :initial-data="selectedItem"
            :options="options"
            :form-id="formId"
            @submit="handleFormSubmit"
            @is-valid="isValid = $event"
        />
    </BaseDialog>
</template>

<script setup lang="ts">
import type { Department } from '@common/types/department/department';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import DepartmentForm from '@components/forms/DepartmentForm.vue';
import { computed, ref } from 'vue';

import { useDepartmentStore } from '@/store/DepartmentStore.ts';

const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    selectedItem?: Department | null;
    options: {
        users: SelectOption[];
        competencyGroups: SelectOption[];
    };
}>();

const emit = defineEmits<{
    submit: [payload: Department];
}>();

const store = useDepartmentStore();

const isValid = ref(false);
const formId = 'department-form';
const title = computed(() => (props.selectedItem ? 'Редактировать отдел' : 'Создать отдел'));

const handleFormSubmit = (formData: object) => {
    emit('submit', formData as Department);
};
</script>
