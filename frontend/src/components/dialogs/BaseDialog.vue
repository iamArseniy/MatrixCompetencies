<template>
    <LUDialog :open="open" @update:open="(val) => !val && emit('cancel')">
        <LUDialogTrigger as-child>
            <slot name="trigger" />
        </LUDialogTrigger>

        <LUDialogContent class="sm:max-w-[425px]">
            <LUDialogHeader>
                <LUDialogTitle :class="{ 'text-center mb-0': text.isCenter }">
                    {{ text.title }}
                </LUDialogTitle>
            </LUDialogHeader>

            <div class="space-y-4 py-4">
                <slot />
            </div>

            <LUDialogFooter>
                <slot name="footer">
                    <LUButton type="button" variant="outline" @click="emit('cancel')">
                        {{ props.text.cancel ?? 'Отмена' }}
                    </LUButton>
                    <LUButton
                        :type="validityState?.formId ? 'submit' : 'button'"
                        :disabled="validityState?.isSubmitting || (validityState?.formId && !validityState?.isValid)"
                        :form="validityState?.formId"
                        @click="!validityState?.formId && $emit('submit')"
                    >
                        <span v-if="validityState?.isSubmitting" class="spinner" />
                        <span v-else>
                            {{ props.text.submit ?? 'Сохранить' }}
                        </span>
                    </LUButton>
                </slot>
            </LUDialogFooter>
        </LUDialogContent>
    </LUDialog>
</template>

<script setup lang="ts">
import {
    LUButton,
    LUDialog,
    LUDialogContent,
    LUDialogFooter,
    LUDialogHeader,
    LUDialogTitle,
    LUDialogTrigger,
} from '@lu';

const props = defineProps<{
    open: boolean;
    text: {
        title: string;
        submit?: string;
        cancel?: string;
        isCenter?: boolean;
    };
    validityState?: {
        isSubmitting?: boolean;
        formId?: string;
        isValid?: boolean;
    };
}>();

const emit = defineEmits<{
    cancel: [];
    submit: [];
}>();
</script>

<style scoped>
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 2px solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spin 0.75s linear infinite;
}
</style>
