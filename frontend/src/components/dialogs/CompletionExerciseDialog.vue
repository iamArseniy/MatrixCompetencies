<template>
    <BaseDialog :open="open" :text="{ title, isCenter: true }" @cancel="handleClose">
        <div class="dialog-container">
            <PartyPopper class="size-30" />
            <h4 class="text-md">
                {{ message }}
            </h4>
        </div>

        <template #footer>
            <div class="footer-container">
                <LUButton class="w-2xs" @click="handleClose">Отлично!</LUButton>
            </div>
        </template>
    </BaseDialog>
</template>

<script setup lang="ts">
import BaseDialog from '@components/dialogs/BaseDialog.vue';
import { PartyPopper } from 'lucide-vue-next';

import { LUButton } from '@/components/lu';

defineProps<{
    open: boolean;
    title: string;
    message: string;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
}>();

const handleClose = () => {
    emit('close');
};
</script>

<style scoped>
.dialog-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    text-align: center;
}

.footer-container {
    display: flex;
    justify-content: center;
    width: 100%;
}
</style>
