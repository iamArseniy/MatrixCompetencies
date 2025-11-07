import { getFullName } from '@lib/utils';
import type { AxiosPromise } from 'axios';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import CompetencyGroupApi from '@/api/requests/competencyGroup';
import DepartmentApi from '@/api/requests/department.ts';
import UsersApi from '@/api/requests/users';
import type { CompetencyGroup } from '@/common/types/competencyGroup/competencyGroup';
import type { Department, DepartmentUpdatePayload } from '@/common/types/department/department.ts';
import type { User } from '@/common/types/user/user';
import { appendUpdateCalls } from '@/composables/useApiCallManager';
import { getArrayDifference } from '@/composables/useArrayDifference';
import { useFetch } from '@/composables/useFetch.ts';
import useFetchMeta from '@/composables/useFetchMeta.ts';
import { useSelectOptions } from '@/composables/useSelectOptions';

export const useDepartmentStore = defineStore('department', () => {
    const departments = ref<Department[]>([]);
    const currentDepartmentDetails = ref<Department | null>(null);

    const usersWithoutDepartment = ref<User[]>([]);
    const allCompetencyGroups = ref<CompetencyGroup[]>([]);

    const { isLoading, error, makeRequest } = useFetch();
    const { isLoading: isOptionsLoading, makeRequest: makeOptionsRequest } = useFetch();

    const options = {
        onUpdate: () => fetchAllDepartments(),
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const usersWithoutDepartmentOptions = useSelectOptions(usersWithoutDepartment, getFullName);
    const competencyGroupOptions = useSelectOptions(allCompetencyGroups);

    const combinedUsersForEdit = computed(() => {
        const currentUserList = (currentDepartmentDetails.value?.users as User[]) ?? [];
        const currentLead = currentDepartmentDetails.value?.lead ? [currentDepartmentDetails.value.lead as User] : [];
        const userMap = new Map<number, User>();
        [...currentUserList, ...currentLead, ...usersWithoutDepartment.value].forEach((user) => {
            if (user?.id) {
                userMap.set(user.id, user);
            }
        });
        return Array.from(userMap.values());
    });
    const editDepartmentUserOptions = useSelectOptions(combinedUsersForEdit, getFullName);
    const sourceUsersForEdit = computed(() => currentDepartmentDetails.value?.users as User[]);
    const sourceCompetencyGroupsForEdit = computed(() => currentDepartmentDetails.value?.departmentCompetencyGroups);
    const initialUserOptionsForEdit = useSelectOptions(sourceUsersForEdit, getFullName);
    const initialCompetencyGroupOptionsForEdit = useSelectOptions(sourceCompetencyGroupsForEdit);

    async function fetchUsersWithoutDepartment() {
        const response = await makeOptionsRequest(() => UsersApi.getUsersWithoutDepartment());
        if (response) {
            usersWithoutDepartment.value = response.data;
        }
    }

    async function fetchDialogOptions(force = false) {
        if (allCompetencyGroups.value.length > 0 && !force) return;
        const competencyGroupsRes = await makeOptionsRequest(() => CompetencyGroupApi.getAllWithoutPagination());
        if (competencyGroupsRes) {
            allCompetencyGroups.value = competencyGroupsRes.data.items;
        }
    }

    const fetchAllDepartments = async () => {
        const response = await makeRequest(() => DepartmentApi.getAll(fetchMeta.value));
        if (response) {
            departments.value = response.data.items;
            totalPages.value = response.data.meta.total_pages;
        }
    };

    const fetchDepartmentById = async (id: number) => {
        const response = await makeRequest(() => DepartmentApi.getById(id), true);
        if (response) {
            currentDepartmentDetails.value = response.data;
        }
    };

    const createDepartment = async (payload: Department) => {
        await makeRequest(() => DepartmentApi.create(payload));
        await reloadData();
    };

    const updateDepartment = async (payload: DepartmentUpdatePayload, initialState: Department) => {
        const departmentId = payload.id;
        if (!departmentId) throw new Error('Department ID is missing');

        const apiCalls: AxiosPromise[] = [];

        if (payload.name !== initialState.name || payload.description !== initialState.description) {
            apiCalls.push(DepartmentApi.update(departmentId, { name: payload.name, description: payload.description }));
        }

        if (payload.lead_id && Number(payload.lead_id) !== initialState.lead?.id) {
            apiCalls.push(DepartmentApi.setLead(departmentId, Number(payload.lead_id)));
        }

        const usersDifference = getArrayDifference(initialState.users, payload.users);
        appendUpdateCalls({
            difference: usersDifference,
            entityId: departmentId,
            addFn: (entityId, itemId) => DepartmentApi.addUser(entityId, itemId),
            removeFn: (entityId, itemId) => DepartmentApi.removeUser(entityId, itemId),
            apiCalls,
        });

        const groupsDifference = getArrayDifference(initialState.departmentCompetencyGroups, payload.competency_groups);
        appendUpdateCalls({
            difference: groupsDifference,
            entityId: departmentId,
            addFn: (entityId, itemId) => DepartmentApi.addCompetencyGroup(entityId, itemId),
            removeFn: (entityId, itemId) => DepartmentApi.removeCompetencyGroup(entityId, itemId),
            apiCalls,
        });

        if (apiCalls.length > 0) {
            await makeRequest(() => Promise.all(apiCalls));
            await reloadData();
        }
    };

    const deleteDepartment = async (id: number) => {
        await makeRequest(() => DepartmentApi.delete(id));
        await reloadData();
    };

    return {
        departments,
        currentDepartmentDetails,
        isLoading,
        isOptionsLoading,
        error,
        fetchMeta,
        totalPages,
        reloadData,
        fetchAllDepartments,
        fetchDepartmentById,
        createDepartment,
        updateDepartment,
        deleteDepartment,
        competencyGroupOptions,
        fetchDialogOptions,
        usersWithoutDepartmentOptions,
        fetchUsersWithoutDepartment,
        editDepartmentUserOptions,
        initialUserOptionsForEdit,
        initialCompetencyGroupOptionsForEdit,
    };
});
