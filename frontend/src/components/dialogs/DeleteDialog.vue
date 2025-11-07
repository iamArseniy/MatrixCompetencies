<template>
    <LUAlertDialog :open="open">
        <LUAlertDialogContent class="confirmation-dialog">
            <LUAlertDialogHeader>
                <LUAlertDialogTitle>Подтвердите удаление</LUAlertDialogTitle>
                <p class="confirmation-dialog__description">{{ deleteConfig }}</p>

                <div v-if="withInputConfirmation" class="confirmation-dialog__input-area">
                    <p class="confirmation-dialog__input-prompt">
                        Пожалуйста, введите "<strong>{{ confirmationText }}</strong
                        >" для подтверждения.
                    </p>
                    <LUInput
                        v-model="userInput"
                        class="confirmation-dialog__input"
                        type="text"
                        :placeholder="confirmationText"
                    />
                </div>
            </LUAlertDialogHeader>

            <LUAlertDialogFooter>
                <LUAlertDialogCancel @click="handleCancel"> Отмена </LUAlertDialogCancel>
                <LUAlertDialogAction
                    :disabled="isConfirmDisabled"
                    class="confirmation-dialog__action--destructive"
                    @click.prevent="handleConfirm"
                >
                    Удалить
                </LUAlertDialogAction>
            </LUAlertDialogFooter>
        </LUAlertDialogContent>
    </LUAlertDialog>
</template>

<script setup lang="ts">
import {
    LUAlertDialog,
    LUAlertDialogAction,
    LUAlertDialogCancel,
    LUAlertDialogContent,
    LUAlertDialogFooter,
    LUAlertDialogHeader,
    LUAlertDialogTitle,
    LUInput,
} from '@lu';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        open: boolean;
        deleteConfig: string;
        withInputConfirmation?: boolean;
    }>(),
    {
        withInputConfirmation: false,
    }
);

const emit = defineEmits<{
    submit: [];
    cancel: [];
}>();

const confirmationText = 'ПОДТВЕРЖДАЮ УДАЛЕНИЕ';
const userInput = ref<string>('');

const isConfirmDisabled = computed(() => {
    if (!props.withInputConfirmation) {
        return false;
    }
    return userInput.value !== confirmationText;
});

const handleConfirm = () => {
    emit('submit');
};

const handleCancel = () => {
    userInput.value = '';
    emit('cancel');
};
</script>

<style scoped lang="scss">
.confirmation-dialog__description {
    margin: 0.5rem 0;
}
.confirmation-dialog__input-area {
    margin-top: 1rem;
}
.confirmation-dialog__action--destructive {
    background-color: var(--destructive);
    &:hover {
        background-color: oklch(from var(--destructive) l c h / 0.9);
    }
}
</style>
