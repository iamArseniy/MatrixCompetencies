<template>
    <form :id="formId" @submit.prevent="submit">
        <LUFormField v-slot="{ componentField }" name="name">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">
                    Название
                    <RequiredIndicator />
                </LUFormLabel>
                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="Введите название тега" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-slot="{ componentField }" name="description">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label"> Описание </LUFormLabel>
                <LUFormControl>
                    <LUTextarea v-bind="componentField" placeholder="Введите описание для тега" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
    </form>
</template>

<script setup lang="ts">
import { tagSchema } from '@common/schemas/TagSchema';
import type { Tag } from '@common/types/tag';
import RequiredIndicator from '@components/RequiredIndicator.vue';
import { LUFormControl, LUFormField, LUFormItem, LUFormLabel, LUFormMessage, LUInput, LUTextarea } from '@lu';
import { useForm } from 'vee-validate';
import { watch } from 'vue';

const props = defineProps<{
    initialData?: Tag | null;
    formId: string;
}>();

const emit = defineEmits<{
    submit: [payload: { name: string; description?: string }];
    'is-valid': [validity: boolean];
}>();

const { handleSubmit, meta } = useForm({
    validationSchema: tagSchema,
    initialValues: {
        name: props.initialData?.name ?? '',
        description: props.initialData?.description ?? '',
    },
});

const submit = handleSubmit((formValues) => {
    emit('submit', formValues);
});

watch(
    () => meta.value.valid,
    (isValid) => {
        emit('is-valid', isValid);
    },
    { immediate: true }
);
</script>

<style lang="scss" scoped>
form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;

    &__label {
        font-weight: 500;
    }
}
</style>
