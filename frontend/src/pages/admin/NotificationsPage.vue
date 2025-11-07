<template>
    <div class="my-14 mr-7 w-full notifications__page">
        <span class="block px-4 mb-[30px] sm:px-6 lg:px-8 title">Уведомления</span>
        <LUTabs default-value="tasks" class="h-full">
            <LUTabsList class="mx-4 sm:mx-6 lg:mx-8">
                <LUTabsTrigger value="tasks" class="text-muted-foreground data-[state=active]:text-foreground">
                    Задания
                    <div v-if="exerciseNotifications.length > 0" class="tasks-indicator indicator" />
                </LUTabsTrigger>
                <LUTabsTrigger value="rates" class="text-muted-foreground data-[state=active]:text-foreground">
                    Оценки
                    <div v-if="gradingNotifications.length > 0" class="rates-indicator indicator" />
                </LUTabsTrigger>
            </LUTabsList>
            <LUTabsContent value="tasks">
                <LUTabs default-value="all" class="h-full gap-0">
                    <LUTabsList class="mx-4 sm:mx-6 lg:mx-8">
                        <LUTabsTrigger value="all" class="text-muted-foreground data-[state=active]:text-foreground"
                            >Всё</LUTabsTrigger
                        >
                        <LUTabsTrigger value="tasks" class="text-muted-foreground data-[state=active]:text-foreground"
                            >Задачи</LUTabsTrigger
                        >
                        <LUTabsTrigger value="tests" class="text-muted-foreground data-[state=active]:text-foreground"
                            >Тесты</LUTabsTrigger
                        >
                    </LUTabsList>

                    <LUTabsContent value="tasks">
                        <TableLayout
                            v-model:fetch-meta="store.fetchMetaExercisesTasks"
                            :total-pages="store.totalPagesExercisesTasks"
                            :is-submitting:="store.isLoading"
                            :data="filteredTasks"
                            :columns="ExerciseNotificationColumns"
                            :layout-config="layoutConfig"
                            @row-click="goToExercise"
                        />
                    </LUTabsContent>
                    <LUTabsContent value="tests">
                        <TableLayout
                            v-model:fetch-meta="store.fetchMetaExercisesTests"
                            :total-pages="store.totalPagesExercisesTests"
                            :is-submitting:="store.isLoading"
                            :data="filteredTests"
                            :columns="ExerciseNotificationColumns"
                            :layout-config="layoutConfig"
                            @delete-submit="handleDeleteTest"
                            @row-click="goToExercise"
                        />
                    </LUTabsContent>
                    <LUTabsContent value="all">
                        <TableLayout
                            v-model:fetch-meta="store.fetchMetaExercises"
                            :total-pages="store.totalPagesExercises"
                            :is-submitting:="store.isLoading"
                            :data="exerciseNotifications"
                            :columns="ExerciseNotificationColumns"
                            :layout-config="layoutConfig"
                            @row-click="goToExercise"
                            @delete-submit="handleDeleteTest"
                        />
                    </LUTabsContent>
                </LUTabs>
            </LUTabsContent>

            <LUTabsContent value="rates">
                <TableLayout
                    v-model:fetch-meta="store.fetchMetaGrades"
                    :total-pages="store.totalPagesGrades"
                    :is-submitting:="store.isLoading"
                    :data="gradingNotifications"
                    :columns="GradingNotificationColumns"
                    :layout-config="layoutConfig"
                    :dialog-config="{ 'row-click': 'rateSkill' }"
                />
            </LUTabsContent>
        </LUTabs>
    </div>
</template>

<script setup lang="ts">
import { ExerciseNotificationColumns } from '@common/columns/admin/ExerciseNotificationColumns.ts';
import { GradingNotificationColumns } from '@common/columns/admin/GradingNotificationColumns.ts';
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { GradeNotificationData, GradingNotification } from '@common/types/gradingNotification.ts';
import type { ExerciseNotificationTask, ExerciseNotificationTest, Notification } from '@common/types/notification.ts';
import { LUTabs, LUTabsContent, LUTabsList, LUTabsTrigger } from '@lu';
import { computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';

import type { DialogConfig } from '@/common/types/table/dialogConfig.ts';
import TableLayout from '@/components/tables/TableLayout.vue';
import { useNotificationStore } from '@/store/NotificationStore.ts';

const router = useRouter();

const layoutConfig = {
    hideHeader: true,
    rowActions: { isDeletable: (exercise) => !exercise.entityType?.includes('Задача') },
    showFilterButton: false,
};

const store = useNotificationStore();
onMounted(() => {
    store.fetchAllGradeNotifications();
    store.fetchAllExerciseNotifications();
    store.fetchAllExerciseNotificationsTasks();
    store.fetchAllExerciseNotificationsTests();
});
const gradingNotifications = computed<GradingNotification[]>(() =>
    store.gradeNotifications.map((item: GradeNotificationData) => ({
        id: item.user.id,
        message: `${item.user.firstName} ${item.user.lastName} ждет подтверждение оценки за навык ${item.skill.name}`,
        userScore: item.userMark,
        date: item.userMarkSetAt,
        status: 'Ожидает подтверждения',
        skill: item.skill,
    }))
);

const exerciseNotifications = computed<Notification[]>(() =>
    store.exerciseNotifications.map((item: ExerciseNotificationTest | ExerciseNotificationTask) => {
        if (item.exerciseType === EXERCISE_TYPES.TASK) {
            const taskItem = item as ExerciseNotificationTask;
            return {
                id: taskItem.id,
                message: `${taskItem.employee?.firstName} ${taskItem.employee.lastName} ждет проверку задачи "${taskItem.exerciseName}" навыка "${taskItem.skill.name}"`,
                entityType: 'Задача',
                date: taskItem.endedAt,
            };
        } else {
            const testItem = item as ExerciseNotificationTest;
            return {
                id: testItem.id,
                message: `${testItem?.employee?.firstName} ${testItem?.employee?.lastName} ждет проверку теста "${testItem.exerciseName}" навыка "${testItem?.skill?.name}"`,
                entityType: 'Тест',
                date: testItem.endedAt,
                exerciseRunId: testItem.exerciseRun.id,
            };
        }
    })
);

const filteredTasks = computed(() =>
    store.exerciseNotificationsTasks.map((item: ExerciseNotificationTask) => {
        return {
            id: item.id,
            message: `${item.employee?.firstName} ${item.employee.lastName} ждет проверку задачи "" навыка "${item.skill.name}"`,
            entityType: 'Задача',
            date: item.endedAt,
        };
    })
);

const filteredTests = computed(() =>
    store.exerciseNotificationsTests.map((item: ExerciseNotificationTest) => {
        return {
            id: item.id,
            message: `${item.employee?.firstName} ${item.employee.lastName} ждет проверку теста "" навыка "${item.skill.name}"`,
            entityType: 'Тест',
            date: item.endedAt,
            exerciseRunId: item.exerciseRun.id,
        };
    })
);

const handleDeleteTest = async (id: number) => {
    await store.checkNotification(id);
};

const goToExercise = async (data: any) => {
    if (data.entityType === 'Тест') {
        router.push(`/exercise-runs/${data.exerciseRunId}`);
        await store.checkNotification(data.id);
    } else {
        router.push(`/exercise-runs/${data.id}`);
    }
};
</script>

<style scoped>
.notifications__page * {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

.title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
}

.indicator {
    background-color: orangered;
    height: 10px;
    width: 10px;
    border-radius: 50%;
    margin-left: 8px;
}

@media (max-width: 640px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
}
</style>
