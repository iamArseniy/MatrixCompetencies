<template>
    <form :id="formId" class="form" @submit.prevent="handleSubmit">
        <LUFormField v-slot="{ componentField }" name="password">
            <LUFormItem>
                <LUFormLabel
                    >Новый пароль
                    <RequiredIndicator />
                </LUFormLabel>

                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="password"></LUInput>
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-slot="{ componentField }" name="confirmPassword">
            <LUFormItem>
                <LUFormLabel
                    >Подтвердите новый пароль
                    <RequiredIndicator />
                </LUFormLabel>

                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="password"></LUInput>
                </LUFormControl>

                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
    </form>
</template>

<script setup lang="ts">
import { LUFormControl, LUFormField, LUFormItem, LUFormLabel, LUFormMessage, LUInput } from '@lu';
import { useForm } from 'vee-validate';
import { watch } from 'vue';

import { ChangePasswordSchema } from '@/common/schemas/ChangePasswordSchema.ts';
import RequiredIndicator from '@/components/RequiredIndicator.vue';

const props = defineProps<{
    formId: string;
}>();

const emit = defineEmits<{
    submit: [password: string];
    'is-valid': [validity: boolean];
}>();

const form = useForm({
    validationSchema: ChangePasswordSchema,
});

const handleSubmit = form.handleSubmit((formValue) => {
    emit('submit', formValue.password);
});

watch(
    () => form.meta.value.valid,
    (newState) => {
        emit('is-valid', newState);
    },
    {
        immediate: true,
    }
);
</script>

<style scoped>
.form {
    display: flex;
    flex-direction: column;
    gap: 30px;
    margin: 10px;
}
</style>
