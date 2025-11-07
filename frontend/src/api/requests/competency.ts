import type { CompetencyResponse } from '@common/types/competency/competency.response.ts';
import type { Competency } from '@common/types/competency/competency.ts';
import type { FetchMeta } from '@common/types/util/meta.ts';

import api from '../base.ts';

export default class CompetencyApi {
    static async getAll(fetchMeta?: FetchMeta) {
        return api.get<CompetencyResponse>('competencies', {
            params: fetchMeta,
        });
    }

    static async getAllWithoutPagination() {
        return api.get<CompetencyResponse>('competencies-no-pagination');
    }

    static async getById(id: number) {
        return api.get<Competency>(`competencies/${id}`);
    }

    static async create(payload: Competency) {
        return api.post<Competency>('competencies/create', payload);
    }

    static async update(id: number, payload: Competency) {
        return api.put<Competency>(`competencies/update/${id}`, payload);
    }

    static async delete(id: number) {
        return api.delete(`competencies/delete/${id}`);
    }

    static async removeSkillFromCompetency(competencyId: number, skillId: number) {
        return api.delete(`competencies/${competencyId}/skills/remove/${skillId}`);
    }

    static async getAllCompetencyByCompetencyGroupId(id: number, fetchMeta: FetchMeta) {
        return api.get<CompetencyResponse>(`/competencies/competencyGroup/${id}`, {
            params: fetchMeta,
        });
    }

    static async getAllCompetencyByCompetencyGroupIdWithoutPagination(id: number) {
        return api.get<CompetencyResponse>(`/competencies/competencyGroup/${id}`);
    }
}
