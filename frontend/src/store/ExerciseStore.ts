import type { TestPayload } from '@common/types/testPayload.ts';
import { useFetch } from '@composables/useFetch.ts';
import { useSelectOptions } from '@composables/useSelectOptions.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import ExerciseApi from '@/api/requests/exercise.ts';
import type { Exercise, TaskExercise, TestExercise } from '@/common/types/exercise/exercise.ts';
import type { ExerciseRun } from '@/common/types/exercise/exerciseRun.ts';

import { useAuthStore } from './AuthStore';

export const useExerciseStore = defineStore('exercise', () => {
    const exercises = ref<Exercise[]>([]);
    const allExercises = ref<Exercise[]>([]);
    const exercise = ref<Exercise | TaskExercise | TestExercise | null>(null);
    const currentExercise = ref<Exercise | null>(null);
    const exerciseRunResult = ref<ExerciseRun | null>(null);
    const authStore = useAuthStore();
    const exercisesForSelect = useSelectOptions(exercises);
    const allExerciseOptions = useSelectOptions(allExercises);

    const { isLoading, error, makeRequest } = useFetch();

    const createExerciseTest = async (payload: TestPayload) => {
        await makeRequest(() => ExerciseApi.createTest(payload));
    };

    const updateExerciseTest = async (payload: TestPayload) => {
        await makeRequest(() => ExerciseApi.updateTest(payload));
    };

    const createNewVersionExerciseTest = async (payload: TestPayload) => {
        await makeRequest(() => ExerciseApi.createNewVersionTest(payload));
    };

    const fetchUserExercisesBySkillId = async (skillId: number) => {
        const userId = authStore.user?.id;
        const response = await makeRequest(() => ExerciseApi.getExercisesWithStatusByUserAndSkillId(userId, skillId));
        exercises.value = response.data ?? [];
    };

    const fetchExerciseTitle = async (exerciseId: number) => {
        const userId = authStore.user?.id;
        const response = await makeRequest(() => ExerciseApi.getExerciseTitle(userId, exerciseId));
        exerciseRunResult.value = response.data;
    };

    const fetchAllExercises = async () => {
        const response = await makeRequest(() => ExerciseApi.getAllExercise());
        allExercises.value = response.data ?? [];
    };

    const fetchExerciseById = async (id: number) => {
        const response = await makeRequest(() => ExerciseApi.getExerciseById(id));
        exercise.value = response.data;
    };

    const fetchExerciseBySkillId = async (skillId: number) => {
        const response = await makeRequest(() => ExerciseApi.getExerciseBySkillId(skillId));
        exercises.value = response.data ?? [];
    };

    const deleteExercise = async (id: number) => {
        await makeRequest(() => ExerciseApi.delete(id));
        exercises.value = exercises.value.filter((ex) => ex.id !== id);
        allExercises.value = allExercises.value.filter((ex) => ex.id !== id);
    };

    return {
        exercises,
        exercise,
        currentExercise,
        exerciseRunResult,
        isLoading,
        error,
        fetchExerciseById,
        fetchAllExercises,
        fetchExerciseBySkillId,
        fetchUserExercisesBySkillId,
        fetchExerciseTitle,
        deleteExercise,
        createExerciseTest,
        updateExerciseTest,
        createNewVersionExerciseTest,
        exercisesForSelect,
        allExerciseOptions,
    };
});
