import type { User, UserCreatePayload, UserUpdatePayload, UsersResponse } from '@common/types/user/user';
import type { FetchMeta } from '@common/types/util/meta.ts';

import api from '../base.ts';

export default class UsersApi {
    static async getUsers(fetchMeta?: FetchMeta) {
        return api.get<UsersResponse>('users', {
            params: fetchMeta,
        });
    }

    static async getAllWithoutPagination() {
        return api.get<UsersResponse>('users');
    }

    static async createUser(payload: UserCreatePayload) {
        return api.post<{ user: User; password?: string }>('users/create', payload);
    }

    static async updateUser(id: number, payload: UserUpdatePayload) {
        return api.put<User>(`users/update/${id}`, payload);
    }

    static async deleteUser(id: number) {
        return api.delete(`users/delete/${id}`);
    }

    static async createPassword() {
        return api.get<{ password: string }>('users/create-password');
    }
    static async getUsersWithoutDepartment() {
        return api.get<User[]>('users-no-department');
    }
}
