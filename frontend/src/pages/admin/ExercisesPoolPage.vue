<template>
    <div class="flex flex-col w-full gap-3 exercises-pool__page">
        <span class="exercises-pool__title">Задания</span>
        <LUTabs default-value="tests" class="w-full exercises-pool__tabs">
            <LUTabsList>
                <LUTabsTrigger value="tests" class="text-muted-foreground data-[state=active]:text-foreground">
                    Тесты
                </LUTabsTrigger>
                <LUTabsTrigger value="tasks" class="text-muted-foreground data-[state=active]:text-foreground">
                    Задачи
                </LUTabsTrigger>
                <LUTabsTrigger value="questions" class="text-muted-foreground data-[state=active]:text-foreground">
                    Вопросы
                </LUTabsTrigger>
            </LUTabsList>
            <LUTabsContent value="tests">
                <LUTabs default-value="published" class="w-full exercises-pool__tests_tabs">
                    <LUTabsList>
                        <LUTabsTrigger
                            value="published"
                            class="text-muted-foreground data-[state=active]:text-foreground"
                        >
                            Опубликованные
                        </LUTabsTrigger>
                        <LUTabsTrigger value="draft" class="text-muted-foreground data-[state=active]:text-foreground">
                            Черновик
                        </LUTabsTrigger>
                    </LUTabsList>
                    <LUTabsContent value="published">
                        <TableLayout
                            v-model:fetch-meta="tasksStore.fetchMetaTests"
                            :total-pages="tasksStore.totalPagesTests"
                            :data="publishedTests"
                            :columns="TaskColumns"
                            :layout-config="layoutConfig"
                            :is-submitting="tasksStore.isLoading"
                            @delete-submit="handleDeleteTest"
                            @create-click="handleCreateTest"
                            @edit-click="handleEditTest"
                        />
                    </LUTabsContent>
                    <LUTabsContent value="draft">
                        <TableLayout
                            v-model:fetch-meta="tasksStore.fetchMetaTests"
                            :total-pages="tasksStore.totalPagesTests"
                            :data="draftTests"
                            :columns="TaskColumns"
                            :layout-config="layoutConfig"
                            :is-submitting="tasksStore.isLoading"
                            @delete-submit="handleDeleteTest"
                            @create-click="handleCreateTest"
                            @edit-click="handleEditTest"
                        />
                    </LUTabsContent>
                </LUTabs>
            </LUTabsContent>
            <LUTabsContent value="tasks">
                <TableLayout
                    v-model:fetch-meta="tasksStore.fetchMetaTasks"
                    :total-pages="tasksStore.totalPagesTasks"
                    :data="tasks"
                    :columns="TaskColumns"
                    :layout-config="layoutConfig"
                    :is-submitting="tasksStore.isLoading"
                    @create-click="handleCreateTask"
                    @delete-submit="handleDeleteTask"
                    @edit-click="handleEditTask"
                />
            </LUTabsContent>
            <LUTabsContent value="questions">
                <TableLayout
                    v-model:fetch-meta="questionsStore.fetchMeta"
                    :total-pages="questionsStore.totalPages"
                    :data="questionsPool"
                    :columns="TaskColumns"
                    :layout-config="layoutConfig"
                    :is-submitting="questionsStore.isLoading"
                    :dialog-config="{ create: 'createQuestion', edit: 'editQuestion' }"
                    @delete-submit="handleDeleteQuestion"
                />
            </LUTabsContent>
        </LUTabs>
    </div>
</template>

<script setup lang="ts">
import { TaskColumns } from '@common/columns/admin/TaskColumns.ts';
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { ExercisePool } from '@common/types/pool/exercisePool.ts';
import type { DialogConfig } from '@common/types/table/dialogConfig.ts';
import TableLayout from '@components/tables/TableLayout.vue';
import { LUTabs, LUTabsContent, LUTabsList, LUTabsTrigger } from '@lu';
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

import { useQuestionsStore } from '@/store/QuestionsStore.ts';
import { useSkillStore } from '@/store/SkillStore.ts';
import { useTasksStore } from '@/store/TasksStore.ts';

const tasksStore = useTasksStore();
const skillsStore = useSkillStore();
const questionsStore = useQuestionsStore();

onMounted(async () => {
    await skillsStore.fetchSkills();
    await tasksStore.fetchAllTasks();
    await tasksStore.fetchAllTests();
    await questionsStore.fetchAllQuestions();
});

const layoutConfig = {
    showFilterButton: true,
    createButtonText: 'Создать',
};

const dialogConfig = computed(
    (): DialogConfig => ({
        actionDialogPath: '/src/components/dialogs/CreateQuestionDialog.vue',
        actionOptions: {
            isOpenedFromPool: true,
        },
    })
);

const router = useRouter();

function handleCreateTask() {
    router.push(`/taskConstructor`);
}

const handleEditTask = async (task: any) => {
    //await router.push({ name: `taskConstructor`, params: { id: task.id } });
    await router.push(`/taskConstructor/${task.id}`);
};

const handleDeleteTask = async (id: number) => {
    await tasksStore.deleteTask(id);
};

function handleCreateTest() {
    router.push(`/testConstructor`);
}

const handleEditTest = async (test: any) => {
    //await router.push({ name: `testConstructor`, params: { id: test.id } });
    await router.push(`/testConstructor/${test.id}`);
};

const handleDeleteTest = async (id: number) => {
    await tasksStore.deleteTask(id);
};

const handleDeleteQuestion = async (id: number) => {
    await questionsStore.deleteQuestion(id);
};

const tasks = computed<ExercisePool[]>(() =>
    tasksStore.tasks.map((t) => {
        const skill = skillsStore.skills.find((s) => s.id === t.skill.id);

        return {
            id: t.id,
            name: t.name,
            type: t.type,
            isPublished: t.published,
            skill: t.skill.name,
            competency: skill?.competency?.name,
        };
    })
);

const tests = computed<ExercisePool[]>(() =>
    tasksStore.tests.map((t) => {
        const skill = skillsStore.skills.find((s) => s.id === t.skill.id);

        return {
            id: t.id,
            name: t.name,
            type: t.type,
            isPublished: t.published,
            skill: t.skill.name,
            competency: skill?.competency?.name,
        };
    })
);

const questionsPool = computed<ExercisePool[]>(() =>
    questionsStore.questions.map((q) => {
        const skill = skillsStore.skills.find((s) => s.id === q.skill?.id);

        return {
            id: q.id,
            name: q.text,
            skill: q.skill?.name,
            competency: skill?.competency?.name,
        };
    })
);

const publishedTests = computed(() => tests.value.filter((t) => t.isPublished));
const draftTests = computed(() => tests.value.filter((t) => !t.isPublished));
</script>

<style scoped>
.exercises-pool__page * {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

.exercises-pool__page {
    margin: calc(var(--spacing) * 10);
}

.exercises-pool__title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
}

@media (max-width: 768px) {
    .exercises-pool__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .exercises-pool__page {
        margin: calc(var(--spacing) * 10);
        width: 100%;
    }
}

@media (max-width: 430px) {
    .exercises-pool__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    .exercises-pool__page {
        margin: calc(var(--spacing) * 5);
        align-items: center;
        width: 100%;
    }
    .exercises-pool__tabs div {
        width: 100%;
    }
}
</style>
