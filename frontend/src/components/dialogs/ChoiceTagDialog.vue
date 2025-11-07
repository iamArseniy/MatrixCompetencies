<template>
    <BaseDialog
        :open="open"
        :text="{ title: 'Добавление тега', submit: 'Добавить', isCenter: true }"
        :validity-state="{ isValid, isSubmitting, formId }"
    >
        <ChoiceTagForm :options="props.options" :form-id="formId" @submit="handleSubmit" @is-valid="isValid = $event" />
    </BaseDialog>
</template>

<script setup lang="ts">
import type { Tag } from '@common/types/tag/tag.ts';
import { ref } from 'vue';

import BaseDialog from '@/components/dialogs/BaseDialog.vue';
import ChoiceTagForm from '@/components/forms/ChoiceTagForm.vue';

const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    options: {
        availableTags: Tag[];
    };
}>();

const emit = defineEmits<{
    (e: 'submit', tagId: number): void;
}>();

const formId = 'tag-form';
const isValid = ref(false);

const handleSubmit = (id: number) => {
    emit('submit', id);
};
</script>
