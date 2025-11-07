<template>
    <form :id="formId" class="flex flex-col gap-4" @submit.prevent="submit">
        <LUFormField v-slot="{ componentField }" name="name">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label"
                    >Название
                    <RequiredIndicator />
                </LUFormLabel>
                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="Введите название"></LUInput>
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
        <LUFormField v-slot="{ componentField }" name="description">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Описание</LUFormLabel>
                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="Введите описание" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-if="options.departmentId && !initialData" name="staticDepartment">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Отдел</LUFormLabel>
                <LUFormControl>
                    <LUInput :model-value="options.departmentName" disabled />
                </LUFormControl>
            </LUFormItem>
        </LUFormField>

        <LUFormField v-else v-slot="{ value, handleChange }" name="departments">
            <LUFormItem class="form-group">
                <LUFormControl>
                    <MultiSelect
                        :value="options.department.filter((opt: SelectOption) => value?.includes(opt.value))"
                        :options="options.department"
                        :is-loading="isLoading"
                        label="Отделы"
                        trigger-label="Выберите отделы..."
                        search-placeholder="Поиск отделов..."
                        empty-message="Отделы не выбраны."
                        empty-search-message="Отделы не найдены."
                        @change="
                            (selectedOptions: SelectOption[]) => handleChange(selectedOptions.map((opt) => opt.value))
                        "
                    />
                </LUFormControl>
                <DeleteWarningMessage
                    v-if="initialData"
                    :initial-items="initialDepartmentOptions"
                    :current-items="value"
                    item-name="отдел"
                    class="mt-2"
                />
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-if="initialData?.id" v-slot="{ value, handleChange }" name="competencies">
            <LUFormItem class="form-group">
                <LUFormControl>
                    <MultiSelect
                        :value="initialCompetencyOptions.filter((opt: SelectOption) => value?.includes(opt.value))"
                        :options="initialCompetencyOptions"
                        :is-loading="isLoading"
                        label="Компетенции в группе"
                        trigger-label="Управление компетенциями"
                        search-placeholder="Поиск компетенций..."
                        empty-message="В этой группе нет компетенций."
                        empty-search-message="Компетенция не найдена."
                        @change="
                            (selectedOptions: SelectOption[]) => handleChange(selectedOptions.map((opt) => opt.value))
                        "
                    />
                </LUFormControl>
                <DeleteWarningMessage
                    :initial-items="initialCompetencyOptions"
                    :current-items="value"
                    item-name="компетенцию"
                />
            </LUFormItem>
        </LUFormField>
    </form>
</template>
<script setup lang="ts">
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import DeleteWarningMessage from '@components/DeleteWarningMessage.vue';
import RequiredIndicator from '@components/RequiredIndicator.vue';
import { useSelectOptions } from '@composables/useSelectOptions';
import { LUFormControl, LUFormField, LUFormItem, LUFormLabel, LUFormMessage, LUInput } from '@lu';
import { useForm } from 'vee-validate';
import { computed, watch } from 'vue';

import { competencyGroupSchema } from '@/common/schemas/CompetencyGroupFormSchema.ts';
import MultiSelect from '@/components/MultiSelect.vue';

const props = defineProps<{
    initialData?: CompetencyGroup | null;
    options: {
        department: SelectOption[];
        departmentId?: number;
        departmentName?: string;
    };
    formId: string;
    isLoading?: boolean;
}>();

const emit = defineEmits<{
    submit: [payload: object];
    'is-valid': [validity: boolean];
}>();

const form = useForm({
    validationSchema: competencyGroupSchema,
    initialValues: {
        name: props.initialData?.name ?? '',
        description: props.initialData?.description ?? '',
        competencies: Array.isArray(props.initialData?.competencies)
            ? props.initialData.competencies.map((c) => c.id)
            : [],
        departments:
            props.options.departmentId && !props.initialData
                ? [props.options.departmentId]
                : Array.isArray(props.initialData?.departments)
                  ? props.initialData.departments.map((d) => d.id)
                  : [],
    },
});

const sourceCompetencies = computed(() => props.initialData?.competencies);
const initialCompetencyOptions = useSelectOptions(sourceCompetencies);

const sourceDepartments = computed(() => props.initialData?.departments);
const initialDepartmentOptions = useSelectOptions(sourceDepartments);

const submit = form.handleSubmit((values) => {
    emit('submit', { ...values, id: props.initialData?.id });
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
<style lang="scss" scoped>
.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.form-group__label {
    font-weight: 500;
}
</style>
