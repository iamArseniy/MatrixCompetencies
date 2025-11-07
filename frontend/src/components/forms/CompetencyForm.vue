<template>
    <form :id="formId" class="flex flex-col gap-4" @submit.prevent="submit">
        <div class="form-grid">
            <LUFormField name="name">
                <LUFormItem class="form-group">
                    <div class="form-group__main">
                        <LUFormLabel class="form-group__label">
                            Название
                            <RequiredIndicator />
                        </LUFormLabel>
                        <LUFormControl>
                            <LUInput v-model="name" name="name" type="text" placeholder="Введите название"></LUInput>
                        </LUFormControl>
                    </div>
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="type">
                <LUFormItem class="form-group">
                    <div class="form-group__main">
                        <LUFormLabel>
                            Тип
                            <RequiredIndicator />
                        </LUFormLabel>
                        <LUFormControl>
                            <LUTabs v-bind="componentField" class="w-full">
                                <LUTabsList class="grid w-full grid-cols-2">
                                    <LUTabsTrigger value="HARD"> Проф. навыки</LUTabsTrigger>
                                    <LUTabsTrigger value="SOFT"> Соц. навыки</LUTabsTrigger>
                                </LUTabsList>
                            </LUTabs>
                        </LUFormControl>
                    </div>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>
        </div>

        <LUFormMessage>{{ form.errors.value }}</LUFormMessage>

        <LUFormField v-slot="{ componentField }" name="description">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Описание</LUFormLabel>
                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="Введите описание" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <div v-if="options.groupId && !initialData">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Группа</LUFormLabel>
                <LUInput :model-value="options.groupName" disabled />
            </LUFormItem>
        </div>
        <LUFormField v-else v-slot="{ componentField }" name="competency_group_id" class="w-full">
            <LUFormItem class="form-group w-full">
                <LUFormLabel>
                    Выбрать группу
                    <RequiredIndicator />
                </LUFormLabel>
                <LUSelect v-bind="componentField" class="w-full">
                    <LUFormControl class="w-full">
                        <LUSelectTrigger>
                            <LUSelectValue placeholder="Выберите группу" />
                        </LUSelectTrigger>
                    </LUFormControl>
                    <LUSelectContent>
                        <LUSelectGroup>
                            <LUSelectItem
                                v-for="option in options.competencyGroup"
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

        <LUFormField v-if="initialData?.id" v-slot="{ value, handleChange }" name="skills">
            <LUFormItem class="form-group">
                <LUFormControl>
                    <MultiSelect
                        :is-loading="isLoading"
                        :value="options.skills.filter((opt) => value?.includes(opt.value))"
                        :options="options.skills"
                        label="Навыки в компетенции"
                        trigger-label="Выберите навык..."
                        search-placeholder="Поиск навыков..."
                        empty-message="В этой компетенции нет навыков."
                        empty-search-message="Навык не найден."
                        @change="(selectedOptions) => handleChange(selectedOptions.map((opt) => opt.value))"
                    />
                </LUFormControl>
                <DeleteWarningMessage
                    :initial-items="options.initialSkillOptions"
                    :current-items="value"
                    item-name="Навык"
                />
            </LUFormItem>
        </LUFormField>
    </form>
</template>

<script setup lang="ts">
import { competencySchema } from '@common/schemas/CompetencyFormSchema.ts';
import type { Competency } from '@common/types/competency/competency.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import DeleteWarningMessage from '@components/DeleteWarningMessage.vue';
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
    LUTabs,
    LUTabsList,
    LUTabsTrigger,
} from '@lu';
import { useField, useForm } from 'vee-validate';
import { watch } from 'vue';

import MultiSelect from '@/components/MultiSelect.vue';
import { useAuthStore } from '@/store/AuthStore.ts';

const props = defineProps<{
    initialData?: Competency | null;
    options: {
        competencyGroup: SelectOption[];
        skills: SelectOption[];
        initialSkillOptions?: SelectOption[];
        groupId?: number;
        groupName?: string;
        isLoading?: boolean;
    };
    formId: string;
}>();

const emit = defineEmits<{
    submit: [payload: object];
    'is-valid': [validity: boolean];
}>();

const form = useForm({
    validationSchema: competencySchema,
    initialValues: {
        name: props.initialData?.name ?? '',
        description: props.initialData?.description ?? '',
        type: props.initialData?.type ?? 'HARD',
        competency_group_id: props.initialData
            ? String(props.initialData.competencyGroup?.id)
            : (String(props.options.groupId) ?? undefined),
        skills: props.initialData?.skills?.map((s) => s.id) ?? [],
    },
});
const { value: name } = useField<string>('name');

const submit = form.handleSubmit((values) => {
    emit('submit', values);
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
.form-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;

    @media (min-width: 640px) {
        grid-template-columns: 1fr auto;
        align-items: flex-end;
    }
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group__label {
    font-weight: 500;
}

.form-group__main {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
</style>
