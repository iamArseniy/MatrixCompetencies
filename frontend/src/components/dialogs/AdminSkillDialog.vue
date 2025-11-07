<template>
    <BaseDialog
        :open="isOpen"
        :text="{ title: dialogTitle }"
        :validity-state="{ isSubmitting, formId, isValid }"
        @cancel="handleCancel"
    >
        <p class="dialog-description mb-4 text-sm text-muted-foreground">
            Заполните информацию о навыке. Нажмите сохранить, когда закончите.
        </p>
        <AdminSkillForm
            :form-id="formId"
            :initial-data="selectedItem"
            :options="options"
            :is-loading="store.isOptionsLoading"
            @submit="handleFormSubmit"
            @is-valid="isValid = $event"
        />
    </BaseDialog>
</template>

<script setup lang="ts">
import type { Skill, SkillCreatePayload, SkillUpdatePayload } from '@common/types/skill/skills.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import AdminSkillForm from '@components/forms/AdminSkillForm.vue';
import { computed, ref } from 'vue';

import { useSkillStore } from '@/store/SkillStore';

const props = defineProps<{
    isSubmitting: boolean;
    selectedItem?: Skill | null;
    options: {
        competency: SelectOption[];
        competencyId?: number;
        competencyName?: string;
    };
}>();

const emit = defineEmits<{
    submit: [payload: SkillCreatePayload | SkillUpdatePayload];
}>();

const store = useSkillStore();

const isOpen = defineModel<boolean>('open', { required: true });
const isValid = ref(false);
const formId = 'admin-skill-form';

const dialogTitle = computed(() => (props.selectedItem ? 'Редактировать навык' : 'Создать навык'));

const handleFormSubmit = (formData: SkillCreatePayload | SkillUpdatePayload) => {
    emit('submit', formData);
};

const handleCancel = () => {
    isOpen.value = false;
};
</script>
