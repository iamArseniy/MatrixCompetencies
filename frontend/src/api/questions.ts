import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { QuestionsResponse } from '@common/types/questions.response.ts';
import type { FetchMeta } from '@common/types/util/responseMeta.ts';

import api from './base.ts';

export default class QuestionsApi {
    static async getAll(fetchMeta: FetchMeta) {
        return api.get<QuestionsResponse>('test-questions', {
            params: fetchMeta,
        });
    }

    static async getAllCorrect(fetchMeta: FetchMeta) {
        return api.get<QuestionsResponse>('/test-questions-correct', {
            params: fetchMeta,
        });
    }

    static async getRandom(skillId: number) {
        return api.get<TestQuestion[]>(`/test-questions/random/${skillId}`);
    }

    static async getById(id: number) {
        return api.get<TestQuestion>(`/test-questions/${id}`);
    }

    static async getWithCorrectById(id: number) {
        return api.get<TestQuestion>(`/test-questions-correct/${id}`);
    }

    static async create(payload: TestQuestion) {
        return api.post<TestQuestion>(`/test-questions/create`, payload);
    }

    static async update(id: number, payload: TestQuestion) {
        return api.put<TestQuestion>(`/test-questions/update/${id}`, payload);
    }

    static async delete(id: number) {
        return api.delete<TestQuestion>(`/test-questions/delete/${id}`);
    }
}
