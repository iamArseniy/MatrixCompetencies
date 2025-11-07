import type { CompetencyGroupResponse } from '@common/types/competencyGroup/competencyGroup.response.ts';
import type { CompetencyGroup, CompetencyGroupUpdatePayload } from '@common/types/competencyGroup/competencyGroup.ts';
import type { FetchMeta } from '@common/types/util/meta.ts';

import api from '../base.ts';

export default class CompetencyGroupApi {
    static async getAll(fetchMeta?: FetchMeta) {
        return api.get<CompetencyGroupResponse>('competency-groups', {
            params: fetchMeta,
        });
    }

    static async getAllWithoutPagination() {
        return api.get<CompetencyGroupResponse>('competency-groups');
    }

    static async getById(id: number) {
        return api.get<CompetencyGroup>(`competency-groups/${id}`);
    }

    static async create(payload: CompetencyGroup) {
        return api.post<CompetencyGroup>('competency-groups/create', payload);
    }

    static async update(id: number, payload: CompetencyGroupUpdatePayload) {
        return api.put<CompetencyGroup>(`competency-groups/update/${id}`, payload);
    }

    static async delete(id: number) {
        return api.delete(`competency-groups/delete/${id}`);
    }

    static async removeCompetencyFromGroup(groupId: number, competencyId: number) {
        return api.delete(`competency-groups/${groupId}/competencies/remove/${competencyId}`);
    }

    static async getGroupsByDepartmentId(departmentId: number, fetchMeta: FetchMeta) {
        return api.get<CompetencyGroupResponse>(`competency-groups/department/${departmentId}`, {
            params: fetchMeta,
        });
    }
}
