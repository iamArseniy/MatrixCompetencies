<template>
    <div class="flex flex-col gap-3 test-constructor-page">
        <span v-if="props.id" class="title">Редактирование тестов</span>
        <span v-else class="title">Создание тестов</span>
        <div class="max-w-[1000px] w-full flex flex-col gap-5">
            <div class="flex gap-[2rem] items-end test-constructor-page__competency-skill">
                <div class="grid w-full test-constructor-page__name">
                    <LULabel for="name">Название<RequiredIndicator /></LULabel>
                    <LUInput
                        id="name"
                        v-model="name"
                        type="text"
                        placeholder="Название теста"
                        required
                        class="min-w-[180px]"
                    />
                </div>
                <div class="test-constructor-page__comboboxes">
                    <DropdownList
                        v-model="selectedCompetency"
                        :list="competencyStore.competencyWithoutPaginationOptions"
                        list-name="Компетенция"
                        is-required
                        class="test-constructor-page__combobox"
                        :disabled="!!props.id"
                    />
                    <DropdownList
                        v-model="selectedSkill"
                        :list="competencySkills"
                        list-name="Навык"
                        is-required
                        class="test-constructor-page__combobox"
                        :disabled="!selectedCompetency || !!props.id"
                    />
                </div>
            </div>
            <div class="grid test-constructor-page__description">
                <LULabel for="description">Описание</LULabel>
                <LUTextarea id="description" v-model="description" placeholder="Введите описание к тесту" />
            </div>
            <div class="test-constructor-page__tabs">
                <LUTabs default-value="manual" class="w-full">
                    <LULabel>Создать тест</LULabel>
                    <LUTabsList class="test-constructor-page__tabs-list">
                        <LUTabsTrigger value="manual" class="text-muted-foreground data-[state=active]:text-foreground">
                            Вручную
                        </LUTabsTrigger>
                        <LUTabsTrigger value="auto" class="text-muted-foreground data-[state=active]:text-foreground">
                            Автоматически
                        </LUTabsTrigger>
                    </LUTabsList>
                    <LUTabsContent value="manual">
                        <div class="test-constructor-page__create-add-question-buttons">
                            <LUButton :disabled="isFieldsFilled" @click="openCreateQuestionPopup"
                                >Cоздать вопрос</LUButton
                            >
                            <LUButton :disabled="randomQuestions.length === 0" @click="openAddQuestionPopup">
                                <span v-if="randomQuestions.length">Добавить существующий</span>
                                <span v-else>Вопросы отсутствуют</span></LUButton
                            >
                        </div>
                    </LUTabsContent>
                    <LUTabsContent value="auto">
                        <div class="test-constructor-page__generate-test flex gap-5 items-end">
                            <LUNumberField
                                v-if="thisTestQuestions.length === 0"
                                id="number-of-questions"
                                v-model="number"
                                :default-value="1"
                                :min="1"
                                :max="randomQuestions.length ?? 1"
                                class="test-constructor-page__generate-test-number-field flex-1 max-w-[18.75rem]"
                                :disabled="isFieldsFilled || !randomQuestions.length"
                            >
                                <LULabel for="number-of-questions">Количество вопросов</LULabel>
                                <LUNumberFieldContent>
                                    <LUNumberFieldDecrement />
                                    <LUNumberFieldInput />
                                    <LUNumberFieldIncrement />
                                </LUNumberFieldContent>
                            </LUNumberField>
                            <LUButton
                                v-if="thisTestQuestions.length === 0"
                                class="test-constructor-page__generate-test-button flex-1 max-w-[18.75rem]"
                                :disabled="isFieldsFilled || !randomQuestions.length"
                                @click="generateQuestions"
                            >
                                <span v-if="randomQuestions.length">Сгенерировать тест</span>
                                <span v-else>Вопросы отсутствуют</span>
                            </LUButton>
                            <LUButton
                                v-else
                                class="test-constructor-page__generate-test-button flex-1 max-w-[18.75rem]"
                                :disabled="isFieldsFilled || !randomQuestions.length"
                                @click="thisTestQuestions = []"
                            >
                                <span>Удалить все вопросы</span>
                            </LUButton>
                        </div>
                    </LUTabsContent>
                </LUTabs>
            </div>
        </div>
        <div v-if="thisTestQuestions.length">
            <ExerciseQuestionsCorrect
                v-model="answers"
                :type="EXERCISE_TYPES.TEST"
                :questions="thisTestQuestions"
                @delete-question="deleteQuestionFromTest($event)"
                @replace-question="replaceQuestion($event)"
            />
            <div class="test-constructor-page__save-buttons">
                <LUButton :disabled="isFieldsFilled || !name" @click="saveTestToDraft">Сохранить в черновик</LUButton>
                <LUButton :disabled="isFieldsFilled || !name" @click="saveTestAndPublic"
                    >Сохранить и опубликовать</LUButton
                >
            </div>
        </div>
    </div>
    <AddQuestionDialog
        v-model:is-open="isAddPopupOpen"
        :questions="selectedSkillQuestionsOptions"
        @submit="handleAddQuestions"
    />
    <CreateQuestionDialog v-model:open="isCreatePopupOpen" @submit="saveQuestion" />
</template>

<script setup lang="ts">
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { Competency } from '@common/types/competency/competency.ts';
import type { TestExercise } from '@common/types/exercise/exercise.ts';
import type { Skill } from '@common/types/skill/admin/skills.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import ExerciseQuestionsCorrect from '@components/exercise/ExerciseQuestionsCorrect.vue';
import {
    LUButton,
    LUInput,
    LULabel,
    LUNumberField,
    LUNumberFieldContent,
    LUNumberFieldDecrement,
    LUNumberFieldIncrement,
    LUNumberFieldInput,
    LUTabs,
    LUTabsContent,
    LUTabsList,
    LUTabsTrigger,
    LUTextarea,
} from '@lu';
import { computed, nextTick, onMounted, reactive, ref, watch } from 'vue';

import type { TestQuestion } from '@/common/types/exercise/question';
import DropdownList from '@/components/DropdownList.vue';
import RequiredIndicator from '@/components/RequiredIndicator.vue';
import AddQuestionDialog from '@/components/dialogs/AddQuestionDialog.vue';
import CreateQuestionDialog from '@/components/dialogs/CreateQuestionDialog.vue';
import router from '@/router';
import { useCompetencyStore } from '@/store/CompetencyStore.ts';
import { useExerciseStore } from '@/store/ExerciseStore.ts';
import { useQuestionsStore } from '@/store/QuestionsStore.ts';

const props = defineProps<{ id?: number }>();

const name = defineModel<string>();
const description = ref<string>();
const number = ref<number>(1);
const numberOfQuestions = ref<number>(0);
const isCreatePopupOpen = ref<boolean>(false);
const isAddPopupOpen = ref<boolean>(false);
const selectedCompetency = ref<SelectOption | null>(null);
const selectedSkill = ref<SelectOption | null>(null);
const answers = reactive<Record<number, string | string[]>>({});
const isDeleteReplaceButtonClicked = ref<boolean>(false);
let originalTestLength: boolean;
const exerciseStore = useExerciseStore();
const competencyStore = useCompetencyStore();
const questionsStore = useQuestionsStore();
const competencySkills = computed(() => {
    if (!selectedCompetency.value) return [];

    const competency = competencyStore.competenciesWithoutPagination.find(
        (c) => c.id === selectedCompetency.value.value
    );

    return competency ? competency.skills.map((s: Skill) => ({ value: s.id, label: s.name })) : [];
});

const randomQuestions = computed<TestQuestion[]>(() => {
    return questionsStore.randomQuestions;
});

const selectedSkillQuestionsOptions = computed<SelectOption[]>(() => {
    return randomQuestions.value.map((q) => ({
        value: q.id,
        label: q.text,
    }));
});

watch(selectedSkill, async (newSkill) => {
    await questionsStore.fetchRandomQuestions(newSkill?.value);
});

onMounted(async () => {
    await competencyStore.fetchCompetenciesWithoutPagination();
    await questionsStore.fetchAllQuestions();
    if (props.id) {
        await exerciseStore.fetchExerciseById(props.id);
        name.value = exerciseStore?.exercise?.name;
        description.value = exerciseStore?.exercise?.description;
        const competency = competencyStore.competenciesWithoutPagination.find((c: Competency) =>
            c.skills?.some((s) => s.id === exerciseStore?.exercise?.skill.id)
        );
        if (competency) {
            selectedCompetency.value = { value: competency.id, label: competency.name };
            await nextTick(); // без него не выводится навык
            selectedSkill.value = {
                value: exerciseStore?.exercise?.skill.id,
                label: exerciseStore?.exercise?.skill.name,
            };
        }
        //thisTestQuestions.value = (exerciseStore?.exercise as TestExercise).testQuestions ?? [];
        thisTestQuestions.value =
            (exerciseStore?.exercise as TestExercise).testQuestions?.map((q) => {
                // Находим соответствующий вопрос с полными данными
                const enriched = questionsStore.randomQuestions?.find((qq) => qq.id === q.id);

                // Если не нашли, возвращаем оригинальный вопрос
                if (!enriched) {
                    console.log(`Question ${q.id} not found in randomQuestions`);
                    return q;
                }

                // Обогащаем вопрос данными из randomQuestions
                return {
                    ...q, // Базовые данные из теста
                    hint: enriched.hint ?? q.hint, // Берем hint из обогащенных данных если есть
                    countRights: enriched.countRights ?? q.countRights, // Берем countRights из обогащенных данных
                    answerOptions:
                        q.answerOptions?.map((opt) => {
                            // Для каждого варианта ответа ищем соответствие в обогащенных данных
                            const found = enriched.answerOptions?.find((eo) => eo.id === opt.id);

                            if (found) {
                                console.log(
                                    `Enriched option ${opt.id} with isCorrect: ${found.isCorrect ?? found.is_correct}`
                                );
                                return {
                                    ...opt, // Сохраняем оригинальные данные варианта
                                    isCorrect: found.isCorrect ?? found.is_correct ?? false, // Обновляем isCorrect
                                };
                            }

                            console.log(`Option ${opt.id} not found in enriched data`);
                            return opt; // Если не нашли, возвращаем оригинальный вариант
                        }) ?? [],
                };
            }) ?? [];

        console.log('Final enriched questions:', thisTestQuestions.value);
        originalTestLength = (exerciseStore?.exercise as TestExercise).testQuestions.length;
    }
});

watch(selectedCompetency, () => {
    selectedSkill.value = null;
});

const generateQuestions = () => {
    thisTestQuestions.value = [];
    numberOfQuestions.value = number.value;
    for (let i = 0; i < numberOfQuestions.value; i++) {
        thisTestQuestions.value.push(questionsStore.randomQuestions[i]);
    }
};

const openCreateQuestionPopup = () => {
    isCreatePopupOpen.value = !isCreatePopupOpen.value;
};

const saveQuestion = async (type: 'create' | 'edit', payload: TestQuestion) => {
    payload.skill_id = selectedSkill.value.value;
    if (type === 'create') {
        await questionsStore.createQuestion(payload);
        await questionsStore.fetchRandomQuestions(payload.skill_id);
        const newQuestion = questionsStore.randomQuestions.find((q) => q.id === questionsStore.newQuestionId);
        console.log('New question:', newQuestion);
        if (newQuestion) {
            thisTestQuestions.value.push(newQuestion);
        }
    } else {
        await questionsStore.updateQuestion(payload);
    }
    isCreatePopupOpen.value = false;
};

const openAddQuestionPopup = () => {
    isAddPopupOpen.value = !isAddPopupOpen.value;
};

const thisTestQuestions = ref<TestQuestion[]>([]);

const handleAddQuestions = (questions: SelectOption[]) => {
    const foundQuestions = questions
        .map((q) => questionsStore.randomQuestions.find((x) => x.id === q.value))
        .filter(Boolean) as TestQuestion[];
    thisTestQuestions.value.push(...foundQuestions);
};

const isFieldsFilled = computed(() => {
    return !(selectedCompetency.value && selectedSkill.value);
});

const saveTestToDraft = async () => {
    if (props.id) {
        console.log(thisTestQuestions.value);
        const payload = {
            id: props.id,
            name: name.value,
            description: description.value,
            previous_version_exercise_id: props.id,
            type: EXERCISE_TYPES.TEST,
            skill_id: selectedSkill.value.value,
            published: false,
            questions: {
                new_questions: thisTestQuestions.value.map((q) => ({
                    text: q.text,
                    hint: q.hint ?? null,
                    count_rights:
                        q.count_rights ??
                        (q.type === 'CHECKBOX' ? q.answerOptions.filter((o) => o.isCorrect).length : 1),
                    type: q.type,
                    skill_id: q.skill?.id ?? selectedSkill.value.value, // если в объекте есть skill
                    answer_options: q.answerOptions.map((opt) => ({
                        text: opt.text,
                        is_correct: opt.isCorrect ?? false,
                    })),
                })),
            },
        };
        if (isDeleteReplaceButtonClicked.value || originalTestLength !== thisTestQuestions.value.length) {
            await exerciseStore.createNewVersionExerciseTest(payload);
        } else {
            await exerciseStore.updateExerciseTest(payload);
        }
        router.push({ path: '/exercisesPool' });
    } else {
        const payload = {
            name: name.value,
            description: description.value,
            type: EXERCISE_TYPES.TEST,
            skill_id: selectedSkill.value.value,
            published: false,
            questions: {
                new_questions: thisTestQuestions.value.map((q) => ({
                    text: q.text,
                    hint: q.hint ?? null,
                    count_rights:
                        q.count_rights ??
                        (q.type === 'CHECKBOX' ? q.answerOptions.filter((o) => o.isCorrect).length : 1),
                    type: q.type,
                    skill_id: q.skill?.id ?? selectedSkill.value.value, // если в объекте есть skill
                    answer_options: q.answerOptions.map((opt) => ({
                        text: opt.text,
                        is_correct: opt.isCorrect ?? false,
                    })),
                })),
            },
        };
        await exerciseStore.createExerciseTest(payload);
        router.push({ path: '/exercisesPool' });
    }
};

const saveTestAndPublic = async () => {
    if (props.id) {
        const payload = {
            id: props.id,
            name: name.value,
            description: description.value,
            type: EXERCISE_TYPES.TEST,
            skill_id: selectedSkill.value.value,
            previous_version_exercise_id: props.id,
            published: true,
            questions: {
                new_questions: thisTestQuestions.value.map((q) => ({
                    text: q.text,
                    hint: q.hint ?? null,
                    count_rights:
                        q.count_rights ??
                        (q.type === 'CHECKBOX' ? q.answerOptions.filter((o) => o.isCorrect).length : 1),
                    type: q.type,
                    skill_id: q.skill?.id ?? selectedSkill.value.value,
                    answer_options: q.answerOptions.map((opt) => ({
                        text: opt.text,
                        is_correct: opt.isCorrect ?? false,
                    })),
                })),
            },
        };
        if (isDeleteReplaceButtonClicked.value) {
            await exerciseStore.createNewVersionExerciseTest(payload);
        } else {
            await exerciseStore.updateExerciseTest(payload);
        }
        router.push({ path: '/exercisesPool' });
    } else {
        const payload = {
            name: name.value,
            description: description.value,
            type: EXERCISE_TYPES.TEST,
            skill_id: selectedSkill.value.value,
            published: true,
            questions: {
                new_questions: thisTestQuestions.value.map((q) => ({
                    text: q.text,
                    hint: q.hint ?? null,
                    count_rights:
                        q.count_rights ??
                        (q.type === 'CHECKBOX' ? q.answerOptions.filter((o) => o.isCorrect).length : 1),
                    type: q.type,
                    skill_id: q.skill?.id ?? selectedSkill.value.value,
                    answer_options: q.answerOptions.map((opt) => ({
                        text: opt.text,
                        is_correct: opt.isCorrect ?? false,
                    })),
                })),
            },
        };
        await exerciseStore.createExerciseTest(payload);
        router.push({ path: '/exercisesPool' });
    }
};

const replaceQuestion = (idx: number) => {
    isDeleteReplaceButtonClicked.value = true;
    thisTestQuestions.value.splice(idx, 1);
    const usedIds = new Set(thisTestQuestions.value.map((q) => q.id));
    const available = questionsStore.questions.filter((q) => !usedIds.has(q.id));

    if (available.length === 0) {
        return;
    }
    const random = available[Math.floor(Math.random() * available.length)];
    thisTestQuestions.value.splice(idx, 0, random);
};
const deleteQuestionFromTest = (idx: number) => {
    isDeleteReplaceButtonClicked.value = true;
    thisTestQuestions.value.splice(idx, 1);
};
</script>

<style scoped>
* {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

.test-constructor-page {
    margin: calc(var(--spacing) * 10);
    width: 100%;
}

.title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
}

.test-constructor-page__comboboxes {
    display: flex;
    gap: 2rem;
}

.test-constructor-page__save-buttons {
    display: flex;
    gap: 20px;
    width: 100%;
    justify-content: center;
    align-items: center;
    margin: 30px 0;
}

.test-constructor-page__create-add-question-buttons {
    display: flex;
    gap: 20px;
    margin-top: 34px;
}

.test-constructor-page__create-add-question-buttons button {
    flex: 1;
    min-width: 0;
    max-width: 18.75rem;
}

.test-constructor-page__save-buttons button {
    flex: 1;
    min-width: 0;
    max-width: 18.75rem;
}

.test-constructor-page__questions-list {
    display: flex;
    flex-direction: column;
    align-items: center;
}
textarea {
    overflow-wrap: break-word;
    word-break: break-all;
}

@media (max-width: 768px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    .test-constructor-page {
        margin: calc(var(--spacing) * 10);
        width: 100%;
    }

    .test-constructor-page__name input {
        min-width: 300px;
    }

    .test-constructor-page__competency-skill {
        display: flex;
        flex-direction: column;
        align-items: start;
    }

    .test-constructor-page__questions-list {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 430px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .test-constructor-page {
        margin: calc(var(--spacing) * 5);
        align-items: center;
        width: 100%;
    }

    .test-constructor-page__competency-skill {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    .test-constructor-page__name {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    .test-constructor-page__name input {
        min-width: 0;
    }

    .test-constructor-page__comboboxes {
        display: flex;
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }

    .test-constructor-page__tabs {
        display: flex;
        width: 100%;
    }
    .test-constructor-page__tabs-list {
        width: 100%;
    }

    .test-constructor-page__create-add-question-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    .test-constructor-page__create-add-question-buttons button {
        width: 100%;
        max-width: none;
    }

    .test-constructor-page__generate-test {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        gap: 10px;
    }

    .test-constructor-page__generate-test-number-field {
        width: 100%;
        max-width: none;
    }

    .test-constructor-page__generate-test-button {
        width: 100%;
        max-width: none;
    }

    .test-constructor-page__save-buttons {
        display: flex;
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }

    .test-constructor-page__save-buttons button {
        width: 100%;
    }
}
</style>
