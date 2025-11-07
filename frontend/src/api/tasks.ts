import type { TaskExercise } from '@common/types/exercise/exercise.ts';
import type { TestExercise } from '@common/types/exercise/exercise.ts';
import type { TaskQuestion } from '@common/types/exercise/question.ts';
import type { TaskPayload } from '@common/types/taskPayload.ts';
import type { TasksResponse } from '@common/types/tasks.response.ts';
import type { FetchMeta } from '@common/types/util/responseMeta.ts';

import api from './base.ts';

export default class TasksApi {
    static async getAll(fetchMeta: FetchMeta) {
        return api.get<TasksResponse>('exercises?filter[type]=TASK', {
            params: fetchMeta,
        });
    }

    static async getAllTests(fetchMeta: FetchMeta) {
        return api.get<TasksResponse>('exercises?filter[type]=TEST', {
            params: fetchMeta,
        });
    }
    static async getAllTestsPublished(fetchMeta: FetchMeta) {
        return api.get<TasksResponse>('exercises?filter[type]=TEST&filter[published]=true', {
            params: fetchMeta,
        });
    }
    static async getAllTestsDraft(fetchMeta: FetchMeta) {
        return api.get<TasksResponse>('exercises?filter[type]=TEST&filter[published]=false', {
            params: fetchMeta,
        });
    }

    static async getById(id: number) {
        return api.get<TaskExercise | TaskQuestion>(`exercises/${id}`);
    }

    static async create(payload: TaskPayload) {
        return api.post<TaskExercise | TaskQuestion>(`exercises/create`, payload);
    }

    static async getAllTaskQuestion() {
        return api.get<TasksResponse>('taskQuestions');
    }

    static async getTaskQuestionById(id: number) {
        return api.get<TasksResponse>(`taskQuestions/${id}`);
    }

    static async updateTask(id: number, payload: TaskPayload) {
        return api.put<TaskExercise>(`exercises/update/${id}`, payload);
    }

    static async updateTest(id: number, payload: TaskPayload) {
        return api.put<TestExercise>(`exercises/update/${id}`, payload);
    }

    static async createNewVersionTask(payload: TaskPayload) {
        return api.post<TaskExercise>(`exercises/createNewVersion`, payload);
    }

    static async updateTaskQuestion(id: number, payload: TaskPayload) {
        return api.put<TaskQuestion>(`taskQuestions/update/${id}`, payload);
    }

    static async delete(id: number) {
        return api.delete<TaskExercise | TaskQuestion>(`/exercises/delete/${id}`);
    }
}
