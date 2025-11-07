import type { GradeNotificationResponse } from '@common/types/gradingNotification.ts';
import type {
    ExerciseNotificationResponse,
    ExerciseNotificationTask,
    ExerciseNotificationTest,
} from '@common/types/notification.ts';
import type { FetchMeta } from '@common/types/util/responseMeta.ts';

import api from '../base.ts';

export default class NotificationsApi {
    static async getAllGrades(fetchMeta: FetchMeta) {
        return api.get<GradeNotificationResponse>('/user-skill-scores/pending', {
            params: fetchMeta,
        });
    }

    static async getAllExercises(fetchMeta: FetchMeta) {
        return api.get<ExerciseNotificationResponse>('/notifications?sort=endedAt&direction=DESC', {
            params: fetchMeta,
        });
    }

    static async getAllExercisesTests(fetchMeta: FetchMeta) {
        return api.get<ExerciseNotificationResponse>('/notifications?filter[e.type]=TEST&sort=endedAt&direction=DESC', {
            params: fetchMeta,
        });
    }

    static async getAllExercisesTasks(fetchMeta: FetchMeta) {
        return api.get<ExerciseNotificationResponse>('/notifications?filter[e.type]=TASK&sort=endedAt&direction=DESC', {
            params: fetchMeta,
        });
    }

    static async acceptGrade() {
        return api.post();
    }
    static async check(id: number) {
        return api.post(`/notifications/${id}/check`);
    }
}
