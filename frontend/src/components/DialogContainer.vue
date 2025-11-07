<template>
    <component
        :is="dialogStore.activeDialog.component"
        v-if="dialogStore.activeDialog.component"
        :open="dialogStore.activeDialog.isOpen"
        :is-submitting="dialogStore.isSubmitting"
        v-bind="dialogStore.activeDialog.props"
        @update:open="handleUpdateOpen"
        @submit="handleSubmit"
        @cancel="dialogStore.closeDialog()"
    />
</template>
<script setup lang="ts">
import { useDialogStore } from '@/store/DialogStore';

const dialogStore = useDialogStore();

const handleUpdateOpen = (isOpen: boolean) => {
    if (!isOpen) {
        dialogStore.closeDialog();
    }
};

const handleSubmit = (payload: any) => {
    dialogStore.handleSubmit(payload);
};
</script>
