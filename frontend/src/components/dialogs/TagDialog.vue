<template>
    <BaseDialog
        :open="open"
        :text="{ title: dialogTitle }"
        :validity-state="{ isSubmitting, formId, isValid }"
        @cancel="emit('cancel')"
    >
        <p class="dialog-description text-sm text-muted-foreground">
            Введите информацию о теге. Нажмите сохранить, когда закончите.
        </p>
        <TagForm
            :form-id="formId"
            :initial-data="selectedItem"
            @submit="handleFormSubmit"
            @is-valid="isValid = $event"
        />
    </BaseDialog>
</template>
<script setup lang="ts">
import type { Tag } from '@common/types/tag';
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import TagForm from '@components/forms/TagForm.vue';
import { computed, ref } from 'vue';

const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    selectedItem?: Tag | null;
}>();
const emit = defineEmits<{
    submit: [payload: { name: string; description?: string }];
    cancel: [];
}>();

const isValid = ref(false);
const formId = 'tag-form';
const dialogTitle = computed(() => (props.selectedItem ? 'Редактировать тег' : 'Создать тег'));

const handleFormSubmit = (payload: { name: string; description?: string }) => {
    emit('submit', payload);
};
</script>
