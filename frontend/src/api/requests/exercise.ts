import type { TestPayload } from '@common/types/testPayload.ts';
import type { FetchMeta } from '@common/types/util/responseMeta.ts';

import api from '../base.ts';

export default class ExerciseApi {
    static async getExerciseById(id: number) {
        return api.get(`exercises/${id}`);
    }

    static async getAllExercise() {
        return api.get(`exercises`);
    }

    static async getAllExercisesWithoutPagination() {
        return api.get(`exercises`);
    }

    static async getAllExercisesPaginated(fetchMeta: FetchMeta) {
        return api.get('exercises', { params: fetchMeta });
    }

    static async getExerciseBySkillId(id: number) {
        return api.get(`exercises/skills/${id}`);
    }

    static async delete(id: number) {
        return api.delete(`exercises/delete/${id}`);
    }
    static async createTest(payload: TestPayload) {
        return api.post(`/exercises/create`, payload);
    }

    static async updateTest(payload: TestPayload) {
        return api.put(`/exercises/update/${payload.id}`, payload);
    }
    static async createNewVersionTest(payload: TestPayload) {
        return api.post(`/exercises/createNewVersion`, payload);
    }
    static async getExercisesWithStatusByUserAndSkillId(userId: number, skillId: number) {
        return api.get(`exercises/users/${userId}/skills/${skillId}`);
    }

    static async getExerciseTitle(userId: number, id: number) {
        return api.get(`users/${userId}/exercise/${id}/title-page`);
    }
}
