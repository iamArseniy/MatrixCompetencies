<template>
    <BaseDialog
        :open="open"
        :text="{ title: dialogTitle }"
        :validity-state="{ isSubmitting, formId, isValid }"
        @cancel="emit('cancel')"
    >
        <p class="text-sm text-muted-foreground">
            Заполните информацию о пользователе. Нажмите сохранить, когда закончите.
        </p>
        <UserForm
            :form-id="formId"
            :initial-data="selectedItem"
            :options="props.options"
            :server-error="serverError"
            @submit="handleFormSubmit"
            @is-valid="isValid = $event"
        />
    </BaseDialog>
</template>
<script setup lang="ts">
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import UserForm from '@components/forms/UserForm.vue';
import { computed, ref } from 'vue';

import type { User } from '@/common/types/user/user';

const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    selectedItem?: User | null;
    options: {
        departments: SelectOption[];
        onGeneratePassword?: () => Promise<string | null>;
        password?: string;
    };
    serverError?: string;
}>();
const emit = defineEmits<{
    submit: [payload: User];
    cancel: [];
}>();

const isValid = ref(false);
const formId = 'user-form';
const dialogTitle = computed(() => (props.selectedItem ? 'Редактировать пользователя' : 'Создать пользователя'));

const handleFormSubmit = (payload: User) => {
    emit('submit', payload);
};
</script>
