<template>
    <form class="max-w-[1000px] w-full flex flex-col gap-5 creating-task__container" @submit.prevent="submit">
        <div class="grid gap-0">
            <div class="creating-task__name-competency-skill">
                <LUFormField v-slot="{ componentField }" class="grid w-full" name="name">
                    <LUFormItem class="w-full flex flex-col gap-0">
                        <LUFormLabel for="name">Название<RequiredIndicator /></LUFormLabel>
                        <LUFormControl>
                            <LUInput
                                id="name"
                                v-model="name"
                                type="text"
                                placeholder="Введите название задачи"
                                required
                                v-bind="componentField"
                            />
                        </LUFormControl>
                        <LUFormMessage v-if="!isDesktop">{{ form.errors.value }}</LUFormMessage>
                    </LUFormItem>
                </LUFormField>

                <div class="creating-task__comboboxes">
                    <DropdownList
                        v-model="selectedCompetency"
                        class="creating-task__combobox"
                        :list="competencyStore.competencyWithoutPaginationOptions"
                        list-name="Компетенция"
                        is-required
                        :disabled="!!props.id"
                        @update:model-value="selectedSkill = null"
                    />
                    <DropdownList
                        v-model="selectedSkill"
                        class="creating-task__combobox"
                        :list="competencySkills"
                        :list-name="selectedSkill?.label ?? 'Навык'"
                        is-required
                        :disabled="!selectedCompetency || !!props.id"
                    />
                </div>
            </div>
            <LUFormMessage v-if="isDesktop">{{ form.errors.value }}</LUFormMessage>
        </div>

        <LUFormField v-slot="{ componentField }" name="description" class="grid creating-task__description">
            <LUFormItem class="w-full flex flex-col gap-0">
                <LUFormLabel for="description">Описание</LUFormLabel>
                <LUFormControl>
                    <LUTextarea id="description" placeholder="Введите описание к задаче" v-bind="componentField" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-slot="{ componentField }" name="task" class="grid creating-task__task">
            <LUFormItem class="w-full flex flex-col gap-0">
                <LUFormLabel for="task">Условие<RequiredIndicator /></LUFormLabel>
                <LUFormControl>
                    <LUTextarea id="task" v-model="task" placeholder="Введите условие задачи" v-bind="componentField" />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <LUFormField v-slot="{ componentField }" name="recommendation" class="grid creating-task__recommendation">
            <LUFormItem class="w-full flex flex-col gap-0">
                <LUFormLabel for="recommendation">Рекомендация</LUFormLabel>
                <LUFormControl>
                    <LUTextarea
                        id="recommendation"
                        placeholder="Введите рекомендацию к задаче"
                        v-bind="componentField"
                    />
                </LUFormControl>
                <LUFormMessage />
            </LUFormItem>
        </LUFormField>

        <div class="grid gap-5 creating-task__image-upload">
            <LUInput
                id="image-upload"
                v-model="imageInput"
                type="file"
                class="hidden"
                accept="image/*"
                name="image"
                @change="onFileChange"
            />
            <div class="flex gap-2 creating-task__image-upload-buttons">
                <LUButton
                    variant="outline"
                    type="button"
                    as-child
                    class="cursor-pointer overflow-hidden px-0 creating-task__image-upload-button"
                >
                    <LULabel for="image-upload" class="flex px-2 w-full cursor-pointer overflow-hidden">
                        <span class="w-full truncate">{{ file?.name || 'Загрузить изображение' }}</span>
                    </LULabel>
                </LUButton>
                <LUButton
                    v-if="file || previewURL"
                    type="button"
                    class="cursor-pointer max-w-[40px] creating-task__image-delete-button"
                    variant="outline"
                    @click="deleteImage"
                >
                    <Trash2 variant="outline" />
                </LUButton>
            </div>
            <img
                v-if="previewURL"
                :src="previewURL"
                class="max-h-50 w-auto shadow-lg creating-task__image"
                alt="Картинка к тесту"
            />
        </div>

        <LUButton
            v-if="store.isLoading"
            type="submit"
            class="flex my-5 creating-task__save-button"
            :disabled="isDisabled || store.isLoading"
        >
            Загрузка...
        </LUButton>
        <LUButton v-else class="flex my-5 creating-task__save-button" :disabled="isDisabled">
            Сохранить задачу
        </LUButton>
    </form>
</template>

<script setup lang="ts">
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { Competency } from '@common/types/competency/competency.ts';
import type { TaskExercise } from '@common/types/exercise/exercise.ts';
import type { Skill } from '@common/types/skill/admin/skills.ts';
import type { TaskPayload } from '@common/types/taskPayload.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import {
    LUButton,
    LUFormControl,
    LUFormField,
    LUFormItem,
    LUFormLabel,
    LUFormMessage,
    LUInput,
    LULabel,
    LUTextarea,
} from '@lu';
import { useMediaQuery } from '@vueuse/core';
import { Trash2 } from 'lucide-vue-next';
import { useField, useForm } from 'vee-validate';
import { computed, nextTick, onMounted, ref, watch } from 'vue';

import { createTaskSchema } from '@/common/schemas/CreateTaskSchema.ts';
import DropdownList from '@/components/DropdownList.vue';
import RequiredIndicator from '@/components/RequiredIndicator.vue';
import { useCompetencyStore } from '@/store/CompetencyStore.ts';
import { useExerciseStore } from '@/store/ExerciseStore.ts';
import { useTasksStore } from '@/store/TasksStore.ts';

const props = defineProps<{
    id?: number | string;
}>();

const file = ref<File | null>(null);
const previewURL = ref<string | null>(null);
const originalPreviewURL = ref<string | null>(null);
const { value: name } = useField<string>('name');
const task = ref<string>('');
const originalTask = ref<string>('');
const selectedCompetency = ref<SelectOption | null>(null);
const selectedSkill = ref<SelectOption | null>(null);
const imageInput = ref<HTMLInputElement | null>(null);
const store = useExerciseStore();
const tasksStore = useTasksStore();
const competencyStore = useCompetencyStore();
const currentTask = computed(() => store.exercise);

onMounted(async () => {
    await competencyStore.fetchCompetenciesWithoutPagination();
    if (props.id) {
        await store.fetchExerciseById(props.id);
        if ((store.exercise as TaskExercise | null)?.taskQuestions?.[0]) {
            form.setValues({
                name: (store.exercise as TaskExercise | null)?.name ?? '',
                description: (store.exercise as TaskExercise | null)?.description ?? '',
                recommendation: (store.exercise as TaskExercise | null)?.taskQuestions[0].hint ?? '',
                task: (store.exercise as TaskExercise | null)?.taskQuestions[0].text ?? '',
            });
            originalTask.value = (store.exercise as TaskExercise | null)?.taskQuestions[0].text ?? '';
            const competency = competencyStore.competenciesWithoutPagination.find((c: Competency) =>
                c.skills?.some((s) => s.id === currentTask.value?.skill.id)
            );
            if (competency) {
                selectedCompetency.value = { value: competency.id, label: competency.name };
                await nextTick(); // без него не выводится навык
                selectedSkill.value = {
                    value: currentTask?.value?.skill.id,
                    label: currentTask?.value?.skill.name,
                };
            }
            previewURL.value = (store.exercise as TaskExercise | null)?.taskQuestions[0].image ?? '';
            originalPreviewURL.value = (store.exercise as TaskExercise | null)?.taskQuestions[0].image ?? '';
        }
    }
});

const emit = defineEmits<{
    submit: [payload: object];
    'is-valid': [validity: boolean];
}>();

const form = useForm({
    validationSchema: createTaskSchema,
    initialValues: {
        name: '',
        description: '',
        recommendation: '',
        task: '',
    },
});

const isDisabled = computed(
    () =>
        Object.keys(form.errors.value).length > 0 ||
        !form.meta.value.valid ||
        !selectedCompetency.value ||
        !selectedSkill.value
);

const onFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    const f = target.files?.[0] ?? null;
    file.value = f;

    if (f) {
        previewURL.value = URL.createObjectURL(f);
    } else {
        previewURL.value = '';
    }
};

const deleteImage = () => {
    previewURL.value = '';
    file.value = null;
    imageInput.value = '';
};

const competencySkills = computed(() => {
    if (!selectedCompetency.value) return [];

    const competency = competencyStore.competenciesWithoutPagination.find(
        (c) => c.id === selectedCompetency.value.value
    );

    return competency ? competency.skills.map((s: Skill) => ({ value: s.id, label: s.name })) : [];
});

watch(selectedCompetency, () => {
    selectedSkill.value = null;
});

const submit = form.handleSubmit(async (values) => {
    const isTaskChanged = values.task !== originalTask.value;
    const isPreviewURLChanged = previewURL.value !== originalPreviewURL.value;
    let uploatedPath: string | undefined;
    if (isPreviewURLChanged && file.value) {
        uploatedPath = await tasksStore.uploadImage(file?.value);
    }
    const payload: TaskPayload = {
        name: values.name,
        description: values.description,
        type: EXERCISE_TYPES.TASK,
        skill_id: selectedSkill.value?.value,
        questions: {
            task_question: {
                id: (currentTask.value as TaskExercise)?.taskQuestions?.[0]?.id,
                name: values.name,
                text: values.task,
                hint: values.recommendation,
                image: uploatedPath ?? previewURL.value ?? null,
            },
        },
        published: true,
    };

    if (!props.id) {
        emit('submit', payload);
    } else if (isTaskChanged || isPreviewURLChanged) {
        emit('submit', {
            ...payload,
            previous_version_exercise_id: props.id,
            creator_user_id: 3,
            createNewVersion: true,
        });
    } else {
        emit('submit', { ...payload, createNewVersion: false });
    }
});

const isDesktop = useMediaQuery('(min-width: 769px)');
</script>

<style scoped>
.creating-task__page * {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

.creating-task__page {
    margin: calc(var(--spacing) * 10);
}

h1 {
    font-weight: 600;
}

.creating-task__name-competency-skill {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 2rem;
}

.creating-task__comboboxes {
    display: flex;
    gap: 2rem;
}

button {
    width: 20rem;
}

@media (max-width: 768px) {
    .creating-task__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .creating-task__page {
        margin: calc(var(--spacing) * 10);
        width: 100%;
    }

    .creating-task__name-competency-skill {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .creating-task__comboboxes {
        display: flex;
        width: 100%;
        gap: 10px;
    }
}

@media (max-width: 430px) {
    .creating-task__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    .creating-task__page {
        margin: calc(var(--spacing) * 5);
        align-items: center;
        width: 100%;
    }

    .creating-task__name-competency-skill {
        gap: 10px;
    }

    .creating-task__comboboxes {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .creating-task__image-upload-button {
        flex: 1;
        width: 100%;
    }
    .creating-task__image-upload-button span {
        max-width: 180px;
        width: 100%;
    }

    .creating-task__save-button {
        width: 100%;
    }
}
</style>
