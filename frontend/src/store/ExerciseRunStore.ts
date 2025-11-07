import type { EvaluateMark } from '@common/types/exercise/evaluateMark.ts';
import type { ExerciseRun } from '@common/types/exercise/exerciseRun.ts';
import { useFetch } from '@composables/useFetch.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import ExerciseRunApi from '@/api/exerciseRun.ts';
import type { Exercise } from '@/common/types/exercise/exercise.ts';

export const useExerciseRunStore = defineStore('exerciseRun', () => {
    const exercise = ref<Exercise | null>(null);
    const exerciseRun = ref<ExerciseRun | null>(null);

    const { isLoading, error, makeRequest } = useFetch();

    const fetchExerciseTitle = async (userId: number, id: number) => {
        const response = await makeRequest(() => ExerciseRunApi.getExerciseTitle(userId, id));
        exercise.value = response.data.exercise?.[0] ?? null;
        exerciseRun.value = response.data.latestRun ?? null;
    };

    const fetchExerciseRunById = async (id: number) => {
        exercise.value = null;
        exerciseRun.value = null;

        const response = await makeRequest(() => ExerciseRunApi.getExerciseRunById(id));
        const data = response.data;

        exercise.value = data.exercise;
        const runData = data.exerciseRun;

        if (data.taskQuestion) {
            runData.taskQuestions = data.taskQuestion;
        }
        if (data.testQuestions) {
            runData.testQuestions = data.testQuestions;
        }

        exerciseRun.value = runData;
    };

    const startExerciseRun = async (exerciseId: number) => {
        const response = await makeRequest(() => ExerciseRunApi.start(exerciseId), true);
        exerciseRun.value = response.data;
        return exerciseRun.value;
    };

    const saveExerciseRun = async (payload: any, runId: number) => {
        const response = await makeRequest(() => ExerciseRunApi.save(runId, payload));
        exerciseRun.value = response.data;
        return exerciseRun.value;
    };

    const endExerciseRun = async (payload: any, runId: number) => {
        const response = await makeRequest(() => ExerciseRunApi.end(runId, payload));
        exerciseRun.value = response.data;
        return exerciseRun.value;
    };

    const evaluateTask = async (payload: EvaluateMark, userId: number, runId: number) => {
        await makeRequest(() => ExerciseRunApi.evaluate(payload, userId, runId));
        await fetchExerciseRunById(runId);
        return exerciseRun.value;
    };

    return {
        exerciseRun,
        exercise,
        isLoading,
        error,
        fetchExerciseTitle,
        fetchExerciseRunById,
        startExerciseRun,
        saveExerciseRun,
        endExerciseRun,
        evaluateTask,
    };
});
