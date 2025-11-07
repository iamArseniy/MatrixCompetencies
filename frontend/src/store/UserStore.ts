import { type UserRoleDisplay, displayToRoleMap } from '@common/types/roles.enum.ts';
import type { User, UserCreatePayload, UserUpdatePayload } from '@common/types/user/user.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import DepartmentApi from '@/api/requests/department';
import UsersApi from '@/api/requests/users';
import type { Department } from '@/common/types/department/department';
import { useFetch } from '@/composables/useFetch.ts';
import useFetchMeta from '@/composables/useFetchMeta.ts';
import { useSelectOptions } from '@/composables/useSelectOptions';

export const useUserStore = defineStore('user', () => {
    const users = ref<User[]>([]);
    const allDepartments = ref<Department[]>([]);
    const areDialogOptionsLoaded = ref(false);
    const { isLoading, error, makeRequest } = useFetch();
    const { makeRequest: makeOptionsRequest } = useFetch();

    const options = {
        onUpdate: () => fetchUsers(),
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const departmentOptions = useSelectOptions(allDepartments);

    async function fetchDialogOptions(force = false) {
        if (areDialogOptionsLoaded.value && !force) return;
        const res = await makeOptionsRequest(async () => await DepartmentApi.getAllWithoutPagination());
        allDepartments.value = res.data.items;
        areDialogOptionsLoaded.value = true;
    }

    const fetchUsers = async () => {
        const response = await makeRequest(() => UsersApi.getUsers(fetchMeta.value));
        users.value = response.data.items;
        totalPages.value = response.data.meta.total_pages;
    };

    const createUser = async (
        payload: Omit<UserCreatePayload, 'role' | 'department_id'> & {
            role: UserRoleDisplay;
            department_id?: number | string | null;
        }
    ) => {
        const apiPayload: UserCreatePayload = {
            ...payload,
            department_id:
                payload.department_id && payload.department_id !== 'null' ? Number(payload.department_id) : null,
            role: displayToRoleMap[payload.role],
        }; // TODO ошибка с enumom

        await makeRequest(() => UsersApi.createUser(apiPayload), true);
        await reloadData();
    };

    const updateUser = async (payload: Omit<UserUpdatePayload, 'role'> & { id: number; role: UserRoleDisplay }) => {
        const { id, role, ...updateData } = payload;
        const apiPayload: UserUpdatePayload = {
            ...updateData,
            role: displayToRoleMap[role],
        };

        await makeRequest(() => UsersApi.updateUser(id, apiPayload));
        await reloadData();
    };

    const deleteUser = async (id: number) => {
        await makeRequest(() => UsersApi.deleteUser(id));
        await reloadData();
    };

    const generatePassword = async (): Promise<string | null> => {
        const response = await makeRequest(() => UsersApi.createPassword());
        return response.data.password ?? null;
    };

    return {
        users,
        isLoading,
        error,
        fetchMeta,
        totalPages,
        reloadData,
        fetchUsers,
        createUser,
        updateUser,
        deleteUser,
        generatePassword,
        departmentOptions,
        fetchDialogOptions,
    };
});
