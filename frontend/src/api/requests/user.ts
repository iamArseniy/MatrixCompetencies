import type { IUser } from '@common/types/IUser.ts';
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';

import api from '@/api/base.ts';

export default class UserApi {
    static async getUserById(id: number) {
        return api.get<IUser>(`users/${id}`);
    }

    static async getCurrentUser() {
        return api.get<IUser>(`/current-user`);
    }

    static async setLeadMark(userId: number, skillId: number, data: { leadMark?: number; leadMarkComment?: string }) {
        console.log('in api -u', userId);
        console.log('in api -s', skillId);
        console.log('in api -d', data);
        return api.post(`user-skill-scores/users/${userId}/skills/${skillId}/set-lead-mark`, data);
    }

    static async getAllExerciseRunsForUser(userId: number) {
        return api.get<ExerciseHistory[]>(`users/${userId}/exercise-runs`);
    }
}
