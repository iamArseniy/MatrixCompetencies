<template>
    <form class="grid w-full max-w-sm gap-6" @submit.prevent="submit">
        <LUFormField v-slot="{ componentField }" name="email">
            <LUFormItem class="grid gap-2">
                <LUFormLabel>Почта <RequiredIndicator /></LUFormLabel>
                <LUFormControl>
                    <LUInput required type="email" placeholder="admin@gmail.com" v-bind="componentField" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
        <LUFormField v-slot="{ componentField }" name="password">
            <LUFormItem class="grid gap-2">
                <LUFormLabel>Пароль <RequiredIndicator /></LUFormLabel>
                <LUFormControl>
                    <LUInput required type="password" placeholder="admin1234" v-bind="componentField" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
        <LUButton v-if="isLoading" type="submit" class="w-full" :disabled="isDisabled || isLoading">
            Загрузка...
        </LUButton>
        <LUButton v-else type="submit" class="w-full" :disabled="isDisabled"> Войти </LUButton>
    </form>
</template>

<script setup lang="ts">
import { loginFormSchema } from '@common/schemas/LoginFormSchema.ts';
import type { LoginPayload } from '@common/types/auth/loginPayload.ts';
import RequiredIndicator from '@components/RequiredIndicator.vue';
import { LUButton, LUFormControl, LUFormField, LUFormItem, LUFormLabel, LUFormMessage, LUInput } from '@lu';
import { configure, useForm } from 'vee-validate';
import { computed, watch } from 'vue';

const form = useForm({
    validationSchema: loginFormSchema,
});

const props = defineProps<{
    isLoading: boolean;
    error?: string;
}>();

const emit = defineEmits<{
    submit: [payload: LoginPayload];
    'clear-error': [];
}>();

const isDisabled = computed(() => Object.keys(form.errors.value).length > 0 || !form.meta.value.valid);

configure({
    validateOnBlur: true,
    validateOnChange: true,
    validateOnInput: false,
    validateOnModelUpdate: false,
});

watch(
    () => props.error,
    (newValue) => {
        if (newValue) {
            form.setFieldError('email', props.error);
        }
    }
);

watch(
    () => form.meta.value.pending,
    () => {
        if (form.meta.value.pending) {
            form.setFieldError('email', '');
            emit('clear-error');
        }
    }
);

const submit = form.handleSubmit((values) => {
    emit('submit', values);
});
</script>
