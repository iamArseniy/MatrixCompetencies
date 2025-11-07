<template>
    <BaseDialog
        :open="open"
        :text="{ title }"
        :validity-state="{ isSubmitting, formId, isValid }"
        @cancel="$emit('cancel')"
    >
        <CompetencyGroupForm
            :initial-data="selectedItem"
            :options="options"
            :form-id="formId"
            :is-loading="store.isOptionsLoading"
            @submit="(formData) => $emit('submit', formData)"
            @is-valid="isValid = $event"
        />
    </BaseDialog>
</template>

<script setup lang="ts">
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import CompetencyGroupForm from '@components/forms/CompetencyGroupForm.vue';
import { computed, ref } from 'vue';

import { useCompetencyGroupStore } from '@/store/CompetencyGroupStore';

const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    selectedItem?: CompetencyGroup | null;
    options: {
        department: SelectOption[];
        competency: SelectOption[];
        departmentId?: number;
        departmentName?: string;
    };
}>();

defineEmits<{
    submit: [payload: CompetencyGroup];
    cancel: [];
}>();

const store = useCompetencyGroupStore();

const isValid = ref(false);
const formId = 'competency-group-form';
const title = computed(() => (props.selectedItem ? 'Редактировать группу компетенций' : 'Создать группу компетенций'));
</script>
