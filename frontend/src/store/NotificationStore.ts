import type { TaskExercise } from '@common/types/exercise/exercise.ts';
import type { GradeNotificationData } from '@common/types/gradingNotification.ts';
import type { ExerciseNotificationTask, ExerciseNotificationTest } from '@common/types/notification.ts';
import type { Meta } from '@common/types/util/meta.ts';
import { useFetch } from '@composables/useFetch.ts';
import useFetchMeta from '@composables/useFetchMeta.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import NotificationsApi from '@/api/requests/notifications.ts';

export const useNotificationStore = defineStore('notifications', () => {
    const gradeNotifications = ref<GradeNotificationData[]>([]);
    const exerciseNotifications = ref<(ExerciseNotificationTask | ExerciseNotificationTest)[]>([]);
    const exerciseNotificationsTasks = ref<(ExerciseNotificationTask | ExerciseNotificationTest)[]>([]);
    const exerciseNotificationsTests = ref<(ExerciseNotificationTask | ExerciseNotificationTest)[]>([]);
    const meta = ref<Meta | null>(null);

    const { isLoading, error, makeRequest } = useFetch();

    const optionsExercises = {
        onUpdate: () => fetchAllExerciseNotifications(),
    };
    const {
        fetchMeta: fetchMetaExercises,
        totalPages: totalPagesExercises,
        reloadData: reloadDataExercises,
    } = useFetchMeta(optionsExercises);

    const optionsGrades = {
        onUpdate: () => fetchAllGradeNotifications(),
    };
    const {
        fetchMeta: fetchMetaGrades,
        totalPages: totalPagesGrades,
        reloadData: reloadDataGrades,
    } = useFetchMeta(optionsGrades);

    const optionsExercisesTasks = {
        onUpdate: () => fetchAllExerciseNotificationsTasks(),
    };
    const {
        fetchMeta: fetchMetaExercisesTasks,
        totalPages: totalPagesExercisesTasks,
        reloadData: reloadDataExercisesTasks,
    } = useFetchMeta(optionsExercisesTasks);

    const optionsExercisesTests = {
        onUpdate: () => fetchAllExerciseNotificationsTests(),
    };
    const {
        fetchMeta: fetchMetaExercisesTests,
        totalPages: totalPagesExercisesTests,
        reloadData: reloadDataExercisesTests,
    } = useFetchMeta(optionsExercisesTests);

    const fetchAllGradeNotifications = async () => {
        gradeNotifications.value = [];
        const response = await makeRequest(() => NotificationsApi.getAllGrades(fetchMetaGrades.value));
        gradeNotifications.value = response.data.items;
        totalPagesGrades.value = response.data.meta.total_pages;
    };

    const fetchAllExerciseNotifications = async () => {
        exerciseNotifications.value = [];
        const response = await makeRequest(() => NotificationsApi.getAllExercises(fetchMetaExercises.value));
        exerciseNotifications.value = response.data.items;
        totalPagesExercises.value = response.data.meta.total_pages;
    };

    const fetchAllExerciseNotificationsTests = async () => {
        exerciseNotificationsTests.value = [];
        const response = await makeRequest(() => NotificationsApi.getAllExercisesTests(fetchMetaExercisesTests.value));
        exerciseNotificationsTests.value = response.data.items;
        totalPagesExercisesTests.value = response.data.meta.total_pages;
    };

    const fetchAllExerciseNotificationsTasks = async () => {
        exerciseNotificationsTasks.value = [];
        const response = await makeRequest(() => NotificationsApi.getAllExercisesTasks(fetchMetaExercisesTasks.value));
        exerciseNotificationsTasks.value = response.data.items;
        totalPagesExercisesTasks.value = response.data.meta.total_pages;
    };
    const checkNotification = async (id: number) => {
        await makeRequest(() => NotificationsApi.check(id));
        await reloadDataExercises();
        await reloadDataExercisesTests();
        await reloadDataExercisesTasks();
    };

    return {
        gradeNotifications,
        exerciseNotifications,
        exerciseNotificationsTasks,
        exerciseNotificationsTests,
        isLoading,
        error,
        fetchAllGradeNotifications,
        fetchAllExerciseNotifications,
        fetchAllExerciseNotificationsTasks,
        fetchAllExerciseNotificationsTests,
        fetchMetaExercises,
        totalPagesExercises,
        fetchMetaExercisesTasks,
        totalPagesExercisesTasks,
        fetchMetaExercisesTests,
        totalPagesExercisesTests,
        fetchMetaGrades,
        totalPagesGrades,
        checkNotification,
    };
});
