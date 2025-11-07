import type { AnswerOption } from '@common/types/exercise/answerOption.ts';
import type { EvaluateMark } from '@common/types/exercise/evaluateMark.ts';

import api from './base.ts';

export default class ExerciseRunApi {
    static async getExerciseTitle(userId: number, id: number) {
        return api.get(`users/${userId}/exercise/${id}/title-page`);
    }

    static async getExerciseRunById(id: number) {
        return api.get(`exercise-runs/${id}`);
    }

    static async getAllExerciseRuns(userId: number) {
        return api.get(`users/${userId}/exercise-runs`);
    }

    static async getAllExerciseRunsById(userId: number, exerciseId: number) {
        return api.get(`exercise-runs/users/${userId}/exercise/${exerciseId}`);
    }

    static async start(id: number) {
        return api.post(`start-run/exercises/${id}`);
    }

    static async save(id: number, payload: AnswerOption) {
        return api.post<AnswerOption[]>(`save/exercise-runs/${id}`, payload);
    }

    static async end(id: number, payload: AnswerOption) {
        return api.post<AnswerOption[]>(`end/exercise-runs/${id}`, payload);
    }

    static async evaluate(payload: EvaluateMark, userId: number, id: number) {
        return api.post<EvaluateMark>(`/users/${userId}/evaluate/exercise-runs/${id}`, payload);
    }
}
