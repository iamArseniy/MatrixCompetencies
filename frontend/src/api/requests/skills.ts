import type { AllSkillsResponse, Skill, SkillCreatePayload, SkillUpdatePayload } from '@common/types/skill/skills.ts';
import type { FetchMeta } from '@common/types/util/meta.ts';

import api from '../base.ts';

export default class SkillApi {
    static async getAll(fetchMeta?: FetchMeta) {
        return api.get<AllSkillsResponse>('/skills', {
            params: fetchMeta,
        });
    }

    static async getAllWithoutPagination() {
        return api.get<AllSkillsResponse>('/skills');
    }

    static async getById(id: number) {
        return api.get<Skill>(`'/skills'/${id}`);
    }

    static async create(payload: SkillCreatePayload) {
        return api.post<Skill>('/skills/create', payload);
    }

    static async update(id: number, payload: SkillUpdatePayload) {
        return api.put<Skill>(`/skills/update/${id}`, payload);
    }

    static async delete(id: number) {
        return api.delete(`/skills/delete/${id}`);
    }

    static async getSkillsByCompetencyId(id: number, fetchMeta: FetchMeta) {
        return api.get<AllSkillsResponse>(`/skills/competency/${id}`, {
            params: fetchMeta,
        });
    }

    static async getSkillsByCompetencyIdWithoutPagination(id: number) {
        return api.get<AllSkillsResponse>(`/skills/competency/${id}`);
    }
}
