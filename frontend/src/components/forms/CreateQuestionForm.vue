<template>
    <form :id="props.formId" @submit.prevent="submit">
        <div class="flex flex-col gap-[15px] dialog">
            <div class="flex flex-col">
                <LULabel>
                    <span>Тип вопроса</span>
                    <RequiredIndicator />
                </LULabel>
                <LUSelect v-model="selectedQuestionType">
                    <LUSelectTrigger class="w-full">
                        <LUSelectValue :placeholder="selectedQuestionType ?? 'Тип вопроса'" />
                    </LUSelectTrigger>
                    <LUSelectContent>
                        <LUSelectGroup>
                            <LUSelectItem
                                v-for="questionType in questionsTypes"
                                :key="questionType.value"
                                :value="questionType.value"
                            >
                                {{ questionType.label }}
                            </LUSelectItem>
                        </LUSelectGroup>
                    </LUSelectContent>
                </LUSelect>
            </div>
            <div v-if="props.isOpenedFromPool" class="flex flex-col gap-[15px] dropdown-lists">
                <DropdownList
                    v-model="selectedCompetency"
                    :list="competencyStore.competencyWithoutPaginationOptions"
                    :list-name="props?.selectedItem?.competency ?? 'Компетенция'"
                    is-required
                    class="test-constructor-page__combobox"
                    :disabled="!!props.questionId"
                />
                <DropdownList
                    v-model="selectedSkill"
                    :list="competencySkills"
                    :list-name="props?.selectedItem?.skill ?? 'Навык'"
                    is-required
                    class="test-constructor-page__combobox"
                    :disabled="!selectedCompetency || !!props.questionId"
                />
            </div>
            <LUFormField v-slot="{ componentField }" class="flex flex-col" name="body">
                <LUFormItem>
                    <LUFormLabel for="body">
                        Вопрос
                        <RequiredIndicator />
                    </LUFormLabel>
                    <LUFormControl class="max-h-[100px]">
                        <LUTextarea placeholder="Введите вопрос" class="max-h-[100px]" v-bind="componentField" />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <div class="flex flex-col">
                <LULabel>
                    <span>Рекомендация</span>
                </LULabel>
                <LUTextarea v-model="questionRecommendation" placeholder="Введите рекомендацию" class="max-h-[100px]" />
            </div>

            <div v-if="selectedQuestionType === 'RADIO'" class="flex flex-col">
                <LUScrollArea class="max-h-40 rounded-md overflow-auto scroll">
                    <LURadioGroup v-model="rightAnswer" orientation="vertical" class="gap-0">
                        <div v-for="(answer, index) in answers" :key="answer.id" class="flex items-center space-x-2">
                            <LURadioGroupItem :id="answer.id" :value="answer.id" class="cursor-pointer" />
                            <div v-if="activeIndex === index" class="flex items-center space-x-2 w-full">
                                <LUInput v-model="inputedAnswer" :placeholder="answer.text" />
                                <div class="flex gap-0">
                                    <LUButton
                                        class="cursor-pointer ml-2 size-[40px] p-0 m-0"
                                        variant="ghost"
                                        @click="saveEdit(index)"
                                    >
                                        <Check class="size-5" />
                                    </LUButton>
                                    <LUButton
                                        class="cursor-pointer ml-2 size-[40px] p-0 m-0"
                                        variant="ghost"
                                        @click="cancelEdit(index)"
                                    >
                                        <X class="size-5" />
                                    </LUButton>
                                </div>
                            </div>
                            <div v-if="activeIndex !== index" class="flex items-center justify-between w-full">
                                <LULabel
                                    :for="`r${String(index)}`"
                                    class="cursor-pointer block break-all"
                                    @click="toggleInput(index)"
                                >
                                    {{ answer.text }}
                                </LULabel>
                                <LUButton
                                    :disabled="answers.length <= 2"
                                    class="cursor-pointer ml-2 size-[40px] p-0 m-0"
                                    variant="ghost"
                                    @click="removeAnswer(index)"
                                >
                                    <Trash2 class="size-5" />
                                </LUButton>
                            </div>
                        </div>
                    </LURadioGroup>
                </LUScrollArea>
                <LUButton class="mt-[10px]" type="button" @click="addAnswer"> Добавить вариант ответа </LUButton>
            </div>

            <div v-else-if="selectedQuestionType === 'CHECKBOX'" class="flex flex-col">
                <LUScrollArea class="max-h-40 rounded-md overflow-auto scroll">
                    <div v-for="(answer, index) in answers" :key="index" class="flex items-center space">
                        <CustomCheckbox :id="answer.id" v-model="selectedCheckboxes" :value="answer.id" />
                        <div v-if="activeIndex === index" class="flex items-center space-x-2 w-full">
                            <LUInput v-model="inputedAnswer" :placeholder="answer.text" />
                            <div class="flex gap-0">
                                <LUButton
                                    class="cursor-pointer ml-2 size-[40px] p-0 m-0"
                                    variant="ghost"
                                    @click="saveEdit(index)"
                                >
                                    <Check class="size-5" />
                                </LUButton>
                                <LUButton
                                    class="cursor-pointer ml-2 size-[40px] p-0 m-0"
                                    variant="ghost"
                                    @click="cancelEdit(index)"
                                >
                                    <X class="size-5" />
                                </LUButton>
                            </div>
                        </div>
                        <div v-if="activeIndex !== index" class="flex items-center justify-between w-full">
                            <LULabel
                                :for="`r${String(index)}`"
                                class="cursor-pointer block break-all"
                                @click="toggleInput(index)"
                            >
                                {{ answer.text }}
                            </LULabel>
                            <LUButton
                                :disabled="answers.length <= 2"
                                class="cursor-pointer ml-2 size-[40px] p-0 m-0"
                                variant="ghost"
                                @click="removeAnswer(index)"
                            >
                                <Trash2 class="size-5" />
                            </LUButton>
                        </div>
                    </div>
                </LUScrollArea>
                <LUButton class="mt-[10px]" @click="addAnswer"> Добавить вариант ответа </LUButton>
            </div>

            <div v-else-if="selectedQuestionType === 'INPUT'" class="flex flex-col">
                <LULabel>
                    <span>Ответ</span>
                    <RequiredIndicator />
                </LULabel>
                <LUInput v-model="handleAnswerInput" placeholder="Введите правильный ответ" />
            </div>
            <div class="grid gap-5">
                <LUInput
                    id="image-upload"
                    v-model="imageInput"
                    type="file"
                    class="hidden"
                    accept="image/*"
                    @change="onFileChange"
                />
                <img v-if="previewURL" :src="previewURL" class="h-20 w-auto shadow-lg" alt="Картинка к тесту" />
                <div class="flex gap-2 justify-between image-buttons">
                    <LUButton variant="outline" as-child class="px-0 cursor-pointer overflow-hidden" type="button">
                        <LULabel for="image-upload" class="flex cursor-pointer w-full px-2 overflow-hidden">
                            <span class="max-w-[270px] truncate">{{ file?.name || 'Загрузить изображение' }}</span>
                        </LULabel>
                    </LUButton>
                    <LUButton v-if="file" class="cursor-pointer max-w-[40px]" variant="outline" @click="deleteImage">
                        <Trash2 class="cursor-pointer" variant="outline" />
                    </LUButton>
                </div>
            </div>
            <div>
                <div v-if="selectedQuestionType === 'RADIO' && !rightAnswer" class="text-destructive text-sm">
                    Выберите правильный ответ
                </div>

                <div
                    v-if="selectedQuestionType === 'CHECKBOX' && selectedCheckboxes.length === 0"
                    class="text-destructive text-sm"
                >
                    Выберите хотя бы один правильный ответ
                </div>

                <div v-if="selectedQuestionType === 'INPUT' && !handleAnswerInput" class="text-destructive text-sm">
                    Введите правильный ответ
                </div>

                <div v-if="hasDefaultAnswers" class="text-destructive text-sm">
                    Ответы одинаковые или равны не заполнены
                </div>
            </div>
        </div>
    </form>
</template>

<script setup lang="ts">
import { createQuestionSchema } from '@common/schemas/createQuestionSchema.ts';
import type { AnswerOption } from '@common/types/exercise/answerOption.ts';
import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { ExercisePool } from '@common/types/pool/exercisePool.ts';
import type { Skill } from '@common/types/skill/admin/skills.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import DropdownList from '@components/DropdownList.vue';
import CustomCheckbox from '@components/exercise/CustomCheckbox.vue';
import LUFormControl from '@components/lu/form/LUFormControl.vue';
import LUFormItem from '@components/lu/form/LUFormItem.vue';
import LUFormLabel from '@components/lu/form/LUFormLabel.vue';
import {
    LUButton,
    LUFormField,
    LUFormMessage,
    LUInput,
    LULabel,
    LURadioGroup,
    LURadioGroupItem,
    LUScrollArea,
    LUSelect,
    LUSelectContent,
    LUSelectGroup,
    LUSelectItem,
    LUSelectTrigger,
    LUSelectValue,
    LUTextarea,
} from '@lu';
import { Check, Trash2, X } from 'lucide-vue-next';
import { useForm } from 'vee-validate';
import { computed, onMounted, ref, watch } from 'vue';

import RequiredIndicator from '@/components/RequiredIndicator.vue';
import { useCompetencyStore } from '@/store/CompetencyStore.ts';
import { useQuestionsStore } from '@/store/QuestionsStore.ts';

const props = defineProps<{
    isOpenedFromPool?: boolean;
    questionId?: number;
    selectedItem?: ExercisePool;
    formId?: string;
}>();

const emit = defineEmits<{
    submit: [payload: object];
    'is-valid': [validity: boolean];
}>();
const form = useForm({
    validationSchema: createQuestionSchema,
    initialValues: {
        body: '',
    },
});
const isOpen = defineModel<boolean>('open', { required: false });
const selectedQuestionType = ref<string | null>(null);
const questionBody = ref<string | null>(null);
const questionRecommendation = defineModel<string>('questionRecommendation');
const file = ref<File | null>(null);
const previewURL = ref<string | null>(null);
const originalPreviewURL = ref<string | null>(null);
const handleAnswerInput = ref<string | number>();
const DEFAULT_ANSWER = 'Ваш вариант ответа';
const inputedAnswer = ref<string | number>(DEFAULT_ANSWER);
const prevAnswer = ref<string | number>('');
const activeIndex = ref<number | null>(null);
const imageInput = ref<string | number>('');
const selectedCheckboxes = ref<number[]>([]);
const selectedCompetency = ref<SelectOption | null>(null);
const selectedSkill = ref<SelectOption | null>(null);
const rightAnswer = ref<string | null>(null);
const answers = ref<AnswerOption[]>([
    {
        id: 1,
        text: DEFAULT_ANSWER,
        is_correct: false,
    },
    {
        id: 2,
        text: DEFAULT_ANSWER,
        is_correct: false,
    },
]);
const answersInput = computed<AnswerOption[]>(() => [
    {
        text: handleAnswerInput.value ?? '',
        is_correct: true,
    },
]);
const questionsStore = useQuestionsStore();
const selectedQuestion = computed(() => questionsStore.questions.find((q: TestQuestion) => q.id === props.questionId));

watch(
    () => selectedQuestion.value,
    (newQuestion) => {
        if (newQuestion) {
            form.setFieldValue('body', newQuestion.text);
        }
    },
    { immediate: true }
);

onMounted(async () => {
    await competencyStore.fetchCompetenciesWithoutPagination();

    if (!props.questionId) return;

    await questionsStore.fetchQuestionWithRightById(props.questionId);
    const q = questionsStore.currentQuestionsDetails;
    if (!q) return;

    form.setValues({
        body: q.text ?? '',
    });

    selectedQuestionType.value = q.type;
    questionRecommendation.value = q.hint;

    answers.value = q.answerOptions?.length
        ? q.answerOptions.map((a) => ({
              id: a.id,
              text: a.text,
              is_correct: a.isCorrect,
          }))
        : [
              { id: 1, text: DEFAULT_ANSWER, is_correct: false },
              { id: 2, text: DEFAULT_ANSWER, is_correct: false },
          ];

    rightAnswer.value = q.answerOptions?.find((a) => a.isCorrect)?.id ?? null;

    selectedCheckboxes.value = q.answerOptions?.filter((a) => a.isCorrect).map((a) => a.id) ?? [];

    handleAnswerInput.value = q.answerOptions?.[0]?.text ?? '';

    const competency = competencyStore.competenciesForDialog?.find?.((c) =>
        c.skills?.some((s) => s.id === q.skill?.id)
    );

    selectedCompetency.value = competency ? { value: competency.id, label: competency.name } : null;

    selectedSkill.value = competencySkills?.value.find((s) => s.value === q.skill?.id) ?? null;

    previewURL.value = q.image;
});

watch(handleAnswerInput, (newValue) => {
    answersInput.value[0].text = newValue;
});

const competencyStore = useCompetencyStore();
const competencySkills = computed(() => {
    if (!selectedCompetency.value) return [];

    const competency = competencyStore.competenciesWithoutPagination.find(
        (c) => c.id === selectedCompetency.value.value
    );
    return competency ? competency.skills?.map((s: Skill) => ({ value: s.id, label: s.name })) : [];
});

watch(selectedCompetency, () => {
    selectedSkill.value = null;
});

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

const toggleInput = (index: number) => {
    prevAnswer.value = answers.value[index].text;
    inputedAnswer.value = answers.value[index].text;
    activeIndex.value = index;
};

const addAnswer = () => {
    const newId = answers.value.length + 1;
    answers.value.push({ id: newId, text: DEFAULT_ANSWER, is_correct: false });
};

const saveEdit = (index: number) => {
    if (!inputedAnswer.value) {
        answers.value[index].text = DEFAULT_ANSWER;
    } else {
        answers.value[index].text = inputedAnswer.value;
    }

    activeIndex.value = null;
};

const cancelEdit = (index: number) => {
    answers.value[index].text = prevAnswer.value;
    inputedAnswer.value = prevAnswer.value;
    activeIndex.value = null;
};

const removeAnswer = (index: number) => {
    answers.value.splice(index, 1);
};

const questionsTypes: { value: TestQuestion['type']; label: string }[] = [
    { value: 'RADIO', label: 'С одним вариантом' },
    { value: 'CHECKBOX', label: 'С несколькими вариантами' },
    { value: 'INPUT', label: 'С ручным вводом' },
];

const clearForm = () => {
    selectedQuestionType.value = null;
    questionBody.value = '';
    questionRecommendation.value = '';
    file.value = null;
    previewURL.value = null;
    imageInput.value = '';
    answers.value = [
        { id: 1, text: DEFAULT_ANSWER, is_correct: false },
        { id: 2, text: DEFAULT_ANSWER, is_correct: false },
    ];
    handleAnswerInput.value = '';
    activeIndex.value = null;
};

const hasDefaultAnswers = computed(() => {
    if (selectedQuestionType.value === 'INPUT') return false;
    const hasEmptyOrDefault = answers.value.some(
        (answer) => !answer.text || answer.text === DEFAULT_ANSWER || answer.text.trim() === ''
    );
    const texts = answers.value.map((a) => a.text.trim());
    const hasDuplicates = new Set(texts).size !== texts.length;

    return hasEmptyOrDefault || hasDuplicates;
});

const isFormValid = computed(() => {
    if (!selectedQuestionType.value || !form.meta.value.valid) {
        return false;
    }
    if (!props.questionId && props.isOpenedFromPool && !selectedSkill.value) {
        return false;
    }

    switch (selectedQuestionType.value) {
        case 'RADIO':
            if (!rightAnswer.value) return false;
            return answers.value.every(
                (answer) => answer.text && answer.text !== DEFAULT_ANSWER && answer.text.trim() !== ''
            );

        case 'CHECKBOX':
            if (selectedCheckboxes.value.length === 0) return false;
            return answers.value.every(
                (answer) => answer.text && answer.text !== DEFAULT_ANSWER && answer.text.trim() !== ''
            );

        case 'INPUT':
            return !!handleAnswerInput.value && handleAnswerInput.value !== '';
        default:
            return false;
    }
});

watch(
    isFormValid,
    (newVal) => {
        emit('is-valid', newVal);
    },
    { immediate: true }
);

const submit = form.handleSubmit(async (values) => {
    let uploatedPath: string | undefined;
    const isPreviewURLChanged = previewURL.value !== originalPreviewURL.value;
    if (isPreviewURLChanged && file.value) {
        uploatedPath = await questionsStore.uploadImage(file?.value);
    }
    if (!isFormValid.value) {
        return;
    }
    const typeValue = selectedQuestionType.value as TestQuestion['type'];
    if (typeValue === 'RADIO') {
        answers.value.forEach((a) => (a.is_correct = a.id === rightAnswer.value));
    } else if (typeValue === 'CHECKBOX') {
        answers.value.forEach((a) => {
            a.is_correct = selectedCheckboxes.value.includes(a.id);
        });
    }
    const payload: TestQuestion = {
        text: values.body,
        hint: questionRecommendation.value ?? '',
        type: typeValue,
        count_rights: typeValue === 'CHECKBOX' ? answers.value.filter((a) => a.is_correct === true).length : 1,
        skill_id: selectedSkill.value?.value,
        image: uploatedPath ?? previewURL.value ?? null,
        answer_options:
            typeValue === 'INPUT'
                ? answersInput.value
                : answers.value.map((opt: any) => ({
                      text: opt.text,
                      is_correct: opt.is_correct ?? false,
                  })),
    };
    if (props.questionId) {
        payload.id = props.questionId;
    }
    emit('submit', payload);
});

const handleCancel = () => {
    clearForm();
    isOpen.value = false;
};
</script>

<style scoped>
* {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

textarea {
    overflow-wrap: break-word;
    word-break: break-all;
    max-height: 100px;
}

@media (max-width: 430px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    textarea {
        max-height: 0;
        max-width: 100%;
        overflow-wrap: break-word;
        word-break: break-all;
    }
    img {
        display: none;
    }
    .scroll {
        max-height: 60px;
    }
    .image-buttons {
        width: 100%;
        max-width: 100%;
        align-items: center;
    }
    span {
        max-width: 170px;
    }
    .dialog {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .dropdown-lists {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
}
</style>
