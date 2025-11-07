<template>
    <form :id="formId" @submit.prevent="submit">
        <LUFormField v-slot="{ componentField }" name="name">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">
                    Название
                    <RequiredIndicator />
                </LUFormLabel>
                <LUFormControl>
                    <LUInput v-bind="componentField" type="text" placeholder="Введите название" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-slot="{ componentField }" name="description">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Описание</LUFormLabel>
                <LUFormControl>
                    <LUTextarea v-bind="componentField" placeholder="Введите описание" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-if="options.competencyId && !isEditMode" name="staticCompetency">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">Компетенция</LUFormLabel>
                <LUFormControl>
                    <LUInput :model-value="options.competencyName" disabled />
                </LUFormControl>
            </LUFormItem>
        </LUFormField>

        <LUFormField v-else-if="!isEditMode" v-slot="{ componentField }" name="competencyId">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">
                    Компетенция
                    <RequiredIndicator />
                </LUFormLabel>
                <LUSelect v-bind="componentField">
                    <LUFormControl>
                        <LUSelectTrigger>
                            <LUSelectValue placeholder="Выберите компетенцию" />
                        </LUSelectTrigger>
                    </LUFormControl>
                    <LUSelectContent>
                        <LUSelectGroup>
                            <LUSelectItem
                                v-for="option in options.competency"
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

        <LUFormField v-slot="{ componentField }" name="priority">
            <LUFormItem class="form-group">
                <LUFormLabel class="form-group__label">
                    Приоритет
                    <RequiredIndicator />
                </LUFormLabel>
                <LUSelect v-bind="componentField">
                    <LUFormControl>
                        <LUSelectTrigger>
                            <LUSelectValue placeholder="Выберите приоритет" />
                        </LUSelectTrigger>
                    </LUFormControl>
                    <LUSelectContent>
                        <LUSelectGroup>
                            <LUSelectItem
                                v-for="option in priorityOptions"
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

        <div v-if="isEditMode" class="mt-4 border-t pt-4">
            <LUFormField v-slot="{ value, handleChange }" name="exercises">
                <LUFormItem class="form-group">
                    <LUFormControl>
                        <MultiSelect
                            :value="exerciseStore.exercisesForSelect.filter((opt) => value?.includes(opt.value))"
                            :options="exerciseStore.exercisesForSelect"
                            :is-loading="isLoading"
                            label="Упражнения в навыке"
                            trigger-label="Управление упражнениями"
                            search-placeholder="Найти упражнение..."
                            empty-message="Упражнения не связаны с навыком."
                            empty-search-message="Упражнение не найдено."
                            @change="
                                (selectedOptions: SelectOption[]) =>
                                    handleChange(selectedOptions.map((opt) => opt.value))
                            "
                        />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <DeleteWarningMessage
                v-if="exerciseStore.exercisesForSelect.length > 0"
                :initial-items="exerciseStore.exercisesForSelect"
                :current-items="values.exercises"
                item-name="упражнение"
                class="mt-4"
            />
        </div>
    </form>
</template>

<script setup lang="ts">
import { priorityOptions } from '@common/consts/priority.ts';
import { adminSkillSchema } from '@common/schemas/AdminSkillSchema';
import type { Skill, SkillCreatePayload, SkillUpdatePayload } from '@common/types/skill/skills.ts';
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
    LUTextarea,
} from '@lu';
import { useForm } from 'vee-validate';
import { computed, onMounted, ref, watch } from 'vue';

import { useExerciseStore } from '@/store/ExerciseStore.ts';

const props = defineProps<{
    initialData?: Skill | null;
    options: {
        competency: SelectOption[];
        competencyId?: number;
        competencyName?: string;
    };
    isLoading?: boolean;
    formId: string;
}>();

const emit = defineEmits<{
    submit: [payload: SkillCreatePayload | (SkillUpdatePayload & { exercises: number[] })];
    'is-valid': [validity: boolean];
}>();

const exerciseStore = useExerciseStore();
const isEditMode = computed(() => !!props.initialData);
const initialExerciseIds = ref<number[]>([]);

type FormValues = {
    name: string;
    description?: string;
    competencyId?: number;
    priority: number;
    exercises: number[];
};

const { handleSubmit, meta, setFieldValue, values } = useForm<FormValues>({
    validationSchema: adminSkillSchema,
    initialValues: {
        name: props.initialData?.name ?? '',
        description: props.initialData?.description ?? '',
        competencyId:
            props.options.competencyId && !props.initialData
                ? props.options.competencyId
                : (props.initialData?.competency?.id ?? undefined),
        priority: props.initialData?.priority ?? 1,
        exercises: [],
    },
});

onMounted(async () => {
    if (isEditMode.value && props.initialData?.id) {
        await exerciseStore.fetchExerciseBySkillId(props.initialData.id);
        const exerciseIds = exerciseStore.exercisesForSelect.map((opt) => opt.value as number);
        initialExerciseIds.value = [...exerciseIds];
        setFieldValue('exercises', exerciseIds);
    }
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

.form-context-info {
    font-size: 0.875rem;
    color: var(--muted-foreground);
}
</style>
