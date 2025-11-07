import { type UserRoleDisplay, displayToRoleMap } from '@common/types/roles.enum.ts';
import type { User, UserCreatePayload, UserUpdatePayload } from '@common/types/user/user';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import UsersApi from '@/api/users';

export const useUserStore = defineStore('user', () => {
    const users = ref<User[]>([]);
    const isLoading = ref(false);
    const error = ref<string | null>(null);

    const fetchUsers = async () => {
        isLoading.value = true;
        error.value = null;
        try {
            const response = await UsersApi.getUsers();
            users.value = response.data.items;
        } catch (e: any) {
            error.value = e.message ?? 'Ошибка при загрузке пользователей';
        } finally {
            isLoading.value = false;
        }
    };

    const createUser = async (payload: any) => {
        isLoading.value = true;
        error.value = null;
        try {
            if (!payload.password) {
                throw new Error('Пароль не был предоставлен');
            }

            const apiPayload: UserCreatePayload = {
                email: payload.email,
                firstName: payload.firstName,
                lastName: payload.lastName,
                patronymic: payload.patronymic ?? undefined,
                position: payload.position,
                password: payload.password,
                department_id:
                    payload.department_id && payload.department_id !== 'null' ? Number(payload.department_id) : null,
                role: displayToRoleMap[payload.role as UserRoleDisplay],
            };

            await UsersApi.createUser(apiPayload);
            await fetchUsers();
        } catch (e: any) {
            error.value = e.message ?? 'Ошибка при создании пользователя';
            throw e;
        } finally {
            isLoading.value = false;
        }
    };

    const updateUser = async (payload: any) => {
        isLoading.value = true;
        error.value = null;
        try {
            if (!payload.id) {
                throw new Error('ID пользователя для обновления отсутствует.');
            }

            if (!payload.role) {
                throw new Error('Роль пользователя не указана.');
            }

            const apiPayload: UserUpdatePayload = {
                firstName: payload.firstName,
                lastName: payload.lastName,
                patronymic: payload.patronymic ?? undefined,
                position: payload.position,
                role: displayToRoleMap[payload.role as UserRoleDisplay],
            };
            await UsersApi.updateUser(payload.id, apiPayload);
            await fetchUsers();
        } catch (e: any) {
            const errorMessage = e.response?.data?.message ?? e.message ?? 'Ошибка при обновлении пользователя';
            console.error('Ошибка при обновлении:', errorMessage);
            error.value = errorMessage;
            throw e;
        } finally {
            isLoading.value = false;
        }
    };

    const deleteUser = async (id: number) => {
        isLoading.value = true;
        error.value = null;
        try {
            await UsersApi.deleteUser(id);
            await fetchUsers();
        } catch (e: any) {
            error.value = e.message ?? 'Ошибка при удалении пользователя';
            throw e;
        } finally {
            isLoading.value = false;
        }
    };

    const generatePassword = async (): Promise<string | null> => {
        try {
            const response = await UsersApi.createPassword();
            return response.data.password;
        } catch (e: any) {
            error.value = e.message ?? 'Ошибка при генерации пароля';
            return null;
        }
    };

    return {
        users,
        isLoading,
        error,
        fetchUsers,
        createUser,
        updateUser,
        deleteUser,
        generatePassword,
    };
});
