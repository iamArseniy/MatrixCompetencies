import type { DepartmentsResponse } from '@common/types/department/Departments.response.ts';
import type { Department } from '@common/types/department/department.ts';
import type { FetchMeta } from '@common/types/util/meta.ts';

import api from '../base.ts';

export default class DepartmentApi {
    static async getAll(fetchMeta?: FetchMeta) {
        return api.get<DepartmentsResponse>('departments', {
            params: fetchMeta,
        });
    }

    static async getAllWithoutPagination() {
        return api.get<DepartmentsResponse>('departments');
    }

    static async getById(id: number) {
        return api.get<Department>(`departments/${id}`);
    }

    static async create(payload: Department) {
        return api.post<Department>('departments/create', payload);
    }

    static async update(id: number, payload: { name: string; description?: string }) {
        return api.put<Department>(`departments/update/${id}`, payload);
    }

    static async delete(id: number) {
        return api.delete(`departments/delete/${id}`);
    }

    static async setLead(departmentId: number, userId: number) {
        return api.put(`departments/${departmentId}/lead/set/${userId}`);
    }

    static async addUser(departmentId: number, userId: number) {
        return api.post(`departments/${departmentId}/users/add/${userId}`);
    }

    static async removeUser(departmentId: number, userId: number) {
        return api.delete(`departments/${departmentId}/users/remove/${userId}`);
    }

    static async addCompetencyGroup(departmentId: number, groupId: number) {
        return api.post(`departments/${departmentId}/competency-groups/assign/${groupId}`);
    }

    static async removeCompetencyGroup(departmentId: number, groupId: number) {
        return api.delete(`departments/${departmentId}/competency-groups/remove/${groupId}`);
    }
}
