<template>
    <form :id="formId" class="flex flex-col gap-4" @submit.prevent="submit">
        <LUFormField v-slot="{ componentField }" name="name">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Название <RequiredIndicator /></LUFormLabel>
                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="Введите название отдела"></LUInput>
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

        <LUFormField v-if="availableLeads.length > 0" v-slot="{ componentField }" name="lead_id">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Руководитель <RequiredIndicator /></LUFormLabel>
                <LUSelect v-bind="componentField">
                    <LUFormControl>
                        <LUSelectTrigger>
                            <LUSelectValue placeholder="Выберите руководителя" />
                        </LUSelectTrigger>
                    </LUFormControl>
                    <LUSelectContent>
                        <LUSelectGroup>
                            <LUSelectItem
                                v-for="option in availableLeads"
                                :key="option.value"
                                :value="String(option.value)"
                            >
                                {{ option.label }}
                            </LUSelectItem>
                        </LUSelectGroup>
                    </LUSelectContent>
                </LUSelect>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
        <div v-else class="form-context-info">Нет доступных пользователей для назначения руководителем.</div>

        <LUFormField
            v-if="options?.competencyGroups?.length > 0"
            v-slot="{ value, handleChange }"
            name="competency_groups"
        >
            <LUFormItem class="form-group">
                <LUFormControl>
                    <MultiSelect
                        :is-loading="isLoading"
                        :value="options?.competencyGroups?.filter((opt) => value?.includes(opt.value))"
                        :options="options?.competencyGroups"
                        label="Группы компетенций"
                        trigger-label="Выберите группы..."
                        search-placeholder="Поиск групп..."
                        empty-message="Группы не выбраны."
                        empty-search-message="Группы не найдены."
                        @change="(selectedOptions) => handleChange(selectedOptions.map((opt) => opt.value))"
                    />
                </LUFormControl>
                <DeleteWarningMessage
                    v-if="initialData"
                    :initial-items="options.initialCompetencyGroupOptions"
                    :current-items="value"
                    item-name="группу компетенций"
                    class="mt-2"
                />
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
        <div v-else class="form-context-info">Нет доступных групп компетенций для добавления.</div>

        <LUFormField v-if="availableMembers.length > 0" v-slot="{ value, handleChange }" name="users">
            <LUFormItem class="form-group">
                <LUFormControl>
                    <MultiSelect
                        :value="availableMembers.filter((opt) => value?.includes(opt.value))"
                        :options="availableMembers"
                        label="Участники"
                        trigger-label="Выберите участников..."
                        search-placeholder="Поиск участников..."
                        empty-message="Участники не выбраны."
                        empty-search-message="Участники не найдены."
                        @change="(selectedOptions) => handleChange(selectedOptions.map((opt) => opt.value))"
                    />
                </LUFormControl>
                <DeleteWarningMessage
                    v-if="initialData"
                    :initial-items="options.initialUserOptions"
                    :current-items="value"
                    item-name="участника"
                    class="mt-2"
                />
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>
    </form>
</template>

<script setup lang="ts">
import { departmentSchema } from '@common/schemas/DepartmentFormSchema';
import type { Department } from '@common/types/department/department';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import DeleteWarningMessage from '@components/DeleteWarningMessage.vue';
import MultiSelect from '@components/MultiSelect.vue';
import RequiredIndicator from '@components/RequiredIndicator.vue';
import {
    LUFormControl,
    LUFormField,
    LUFormItem,
    LUFormLabel,
    LUFormMessage,
    LUInput,
    LUSelect,
    LUSelectContent,
    LUSelectGroup,
    LUSelectItem,
    LUSelectTrigger,
    LUSelectValue,
} from '@lu';
import { useForm } from 'vee-validate';
import { computed, watch } from 'vue';

const props = defineProps<{
    initialData?: Department | null;
    formId: string;
    options: {
        users: SelectOption[];
        competencyGroups: SelectOption[];
        initialUserOptions?: SelectOption[];
        initialCompetencyGroupOptions?: SelectOption[];
        isLoading?: boolean;
    };
}>();

const emit = defineEmits<{
    submit: [payload: object];
    'is-valid': [validity: boolean];
}>();

const form = useForm({
    validationSchema: departmentSchema,
    initialValues: {
        name: props.initialData?.name ?? '',
        description: props.initialData?.description ?? '',
        lead_id: props.initialData?.lead?.id ? String(props.initialData.lead.id) : undefined,
        competency_groups: props.initialData?.departmentCompetencyGroups?.map((group) => group.id) ?? [],
        users: props.initialData?.users?.map((user) => user.id) ?? [],
    },
});

const availableLeads = computed((): SelectOption[] => {
    return props.options?.users ?? [];
});

const availableMembers = computed((): SelectOption[] => {
    const selectedLeadId = form.values.lead_id ? Number(form.values.lead_id) : null;
    return props.options.users.filter((user) => user.value !== selectedLeadId);
});

const submit = form.handleSubmit((values) => {
    emit('submit', { ...values, id: props.initialData?.id });
});

watch(
    () => form.meta.value.valid,
    (isValid) => emit('is-valid', isValid),
    { immediate: true }
);

watch(
    () => form.values.lead_id,
    (newLeadId) => {
        if (!newLeadId) return;

        const leadIdAsNumber = Number(newLeadId);
        const currentMembers = form.values.users ?? [];

        if (currentMembers.includes(leadIdAsNumber)) {
            const updatedMembers = currentMembers.filter((id: number) => id !== leadIdAsNumber);
            form.setFieldValue('users', updatedMembers);
        }
    }
);
</script>
