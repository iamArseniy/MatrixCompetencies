import type { TaskExercise } from '@common/types/exercise/exercise.ts';
import type { TaskQuestion } from '@common/types/exercise/question.ts';
import type { TaskPayload } from '@common/types/taskPayload.ts';
import type { Meta } from '@common/types/util/meta.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import { useFetch } from '@composables/useFetch.ts';
import useFetchMeta from '@composables/useFetchMeta.ts';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import TasksApi from '@/api/tasks.ts';
import ImageApi from '@/api/util.ts';

export const useTasksStore = defineStore('tasks', () => {
    const tasks = ref<TaskExercise[]>([]);
    const tests = ref<TaskExercise[]>([]);
    const testsPublished = ref<TaskExercise[]>([]);
    const testsDraft = ref<TaskExercise[]>([]);
    const meta = ref<Meta | null>(null);
    const currentTaskDetails = ref<TaskExercise | TaskQuestion | null>(null);
    const imagePath = ref<string | null>(null);

    const { isLoading, error, makeRequest } = useFetch();

    const optionsTasks = {
        onUpdate: () => fetchAllTasks(),
    };
    const {
        fetchMeta: fetchMetaTasks,
        totalPages: totalPagesTasks,
        reloadData: reloadDataTasks,
    } = useFetchMeta(optionsTasks);

    const optionsTests = {
        onUpdate: () => fetchAllTests(),
    };
    const {
        fetchMeta: fetchMetaTests,
        totalPages: totalPagesTests,
        reloadData: reloadDataTests,
    } = useFetchMeta(optionsTests);

    const optionsTestsPublished = {
        onUpdate: () => fetchAllTestsPublished(),
    };
    const {
        fetchMeta: fetchMetaTestsPublished,
        totalPages: totalPagesTestsPublished,
        reloadData: reloadDataTestsPublished,
    } = useFetchMeta(optionsTestsPublished);

    const optionsTestsDraft = {
        onUpdate: () => fetchAllTestsDraft(),
    };
    const {
        fetchMeta: fetchMetaTestsDraft,
        totalPages: totalPagesTestsDraft,
        reloadData: reloadDataTestsDraft,
    } = useFetchMeta(optionsTestsDraft);

    const fetchAllTasks = async () => {
        tasks.value = [];
        const response = await makeRequest(() => TasksApi.getAll(fetchMetaTasks.value));
        tasks.value = response.data.items;
        totalPagesTasks.value = response.data.meta.total_pages;
    };

    const fetchAllTests = async () => {
        tests.value = [];
        const response = await makeRequest(() => TasksApi.getAllTests(fetchMetaTests.value));
        tests.value = response.data.items;
        totalPagesTests.value = response.data.meta.total_pages;
    };

    const fetchAllTestsPublished = async () => {
        testsPublished.value = [];
        const response = await makeRequest(() => TasksApi.getAllTestsPublished(fetchMetaTestsPublished.value));
        testsPublished.value = response.data.items;
        totalPagesTestsPublished.value = response.data.meta.total_pages;
    };

    const fetchAllTestsDraft = async () => {
        testsDraft.value = [];
        const response = await makeRequest(() => TasksApi.getAllTestsDraft(fetchMetaTestsDraft.value));
        testsDraft.value = response.data.items;
        totalPagesTestsDraft.value = response.data.meta.total_pages;
    };

    const fetchTaskById = async (id: number) => {
        currentTaskDetails.value = null;
        const response = await makeRequest(() => TasksApi.getById(id));
        currentTaskDetails.value = response.data;
    };

    const createTask = async (payload: TaskPayload) => {
        await makeRequest(() => TasksApi.create(payload));
        await reloadDataTasks();
    };

    const updateTask = async (id: number, payload: TaskPayload) => {
        await makeRequest(() =>
            TasksApi.updateTask(id, {
                name: payload.name,
                description: payload.description,
                type: payload.type,
                skillId: payload.skillId,
                published: payload.published,
            })
        );
        await makeRequest(() =>
            TasksApi.updateTaskQuestion(payload.questions?.task_question.id, payload.questions?.task_question)
        );
        await reloadDataTasks();
    };

    const createNewVersionTask = async (payload: TaskPayload) => {
        await makeRequest(() => TasksApi.createNewVersionTask(payload));
        await reloadDataTasks();
    };

    const deleteTask = async (id: number) => {
        await makeRequest(() => TasksApi.delete(id));
        await reloadDataTasks();
    };

    const uploadImage = async (image: File) => {
        const response = await makeRequest(() => ImageApi.uploadImage(image));
        imagePath.value = response.imagePath;
        return response.imagePath.replace(/\\\//g, '/');
    };

    const tasksOptions = computed((): SelectOption[] => {
        return tasks.value.map((t: TaskExercise | TaskQuestion) => ({ value: t.id, label: t.name }));
    });

    return {
        tasks,
        tests,
        testsPublished,
        testsDraft,
        currentTaskDetails,
        isLoading,
        error,
        fetchAllTasks,
        createNewVersionTask,
        fetchAllTests,
        fetchAllTestsPublished,
        fetchAllTestsDraft,
        fetchTaskById,
        createTask,
        updateTask,
        deleteTask,
        tasksOptions,
        uploadImage,
        optionsTests,
        optionsTasks,
        fetchMetaTasks,
        fetchMetaTests,
        fetchMetaTestsPublished,
        fetchMetaTestsDraft,
        totalPagesTestsPublished,
        totalPagesTestsDraft,
        totalPagesTasks,
        totalPagesTests,
    };
});
