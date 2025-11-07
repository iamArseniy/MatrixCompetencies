<template>
    <BaseDialog
        :open="isOpen"
        :text="{
            title: 'Смена пароля',
            submit: 'Сменить',
            isCenter: true,
        }"
        :validity-state="{ isValid, isSubmitting, formId }"
        @cancel="handleCancel"
    >
        <ChangePasswordForm :form-id="formId" @submit="submit" @is-valid="isValid = $event" />
    </BaseDialog>
</template>

<script setup lang="ts">
import { ref } from 'vue';

import type { SkillScore } from '@/common/types/skillScore.ts';
import BaseDialog from '@/components/dialogs/BaseDialog.vue';
import ChangePasswordForm from '@/components/forms/ChangePasswordForm.vue';

const emit = defineEmits<{
    submit: [password: string];
}>();

const formId = 'change-password-form';

const props = defineProps<{
    isSubmitting: boolean;
}>();

const isOpen = defineModel<boolean>('open', { required: true });
const isValid = ref(false);
const submit = (password: string) => {
    emit('submit', password);
};
const handleCancel = () => {
    isOpen.value = false;
};
</script>
