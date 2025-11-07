import { useSelectOptions } from '@composables/useSelectOptions.ts';
import type { AxiosPromise } from 'axios';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import CompetencyGroupApi from '@/api/requests/competencyGroup.ts';
import DepartmentApi from '@/api/requests/department.ts';
import type { CompetencyGroup, CompetencyGroupFormPayload } from '@/common/types/competencyGroup/competencyGroup.ts';
import type { Department } from '@/common/types/department/department.ts';
import { appendUpdateCalls } from '@/composables/useApiCallManager';
import { getArrayDifference } from '@/composables/useArrayDifference';
import { useFetch } from '@/composables/useFetch.ts';
import useFetchMeta from '@/composables/useFetchMeta.ts';
import { useDepartmentStore } from '@/store/DepartmentStore.ts';

export const useCompetencyGroupStore = defineStore('competencyGroup', () => {
    const groups = ref<CompetencyGroup[]>([]);
    const currentGroupDetails = ref<CompetencyGroup | null>(null);
    const departmentId = ref<number | null>(null);
    const departmentStore = useDepartmentStore();

    const allDepartments = ref<Department[]>([]);

    const { isLoading, error, makeRequest } = useFetch();
    const { isLoading: isOptionsLoading, makeRequest: makeOptionsRequest } = useFetch();

    const options = {
        onUpdate: () => fetchAllGroups(),
        id: departmentId,
        onUpdateWithId: async (depId: number) => {
            await fetchGroupsByDepartmentId(depId);
            await departmentStore.fetchDepartmentById(depId);
        },
        catchRoute: '/admin/groups',
    };
    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const departmentOptions = useSelectOptions(allDepartments);

    async function fetchDialogOptions(force = false) {
        if (allDepartments.value.length > 0 && !force) return;
        const departmentsRes = await makeOptionsRequest(() => DepartmentApi.getAll());
        if (departmentsRes) {
            allDepartments.value = departmentsRes.data.items;
        }
    }

    const fetchAllGroups = async () => {
        const response = await makeRequest(() => CompetencyGroupApi.getAll(fetchMeta.value));
        if (response) {
            groups.value = response.data.items;
            totalPages.value = response.data.meta.total_pages;
        }
    };

    const fetchGroupById = async (id: number) => {
        const response = await makeRequest(() => CompetencyGroupApi.getById(id));
        if (response) {
            currentGroupDetails.value = response.data;
        }
    };

    const fetchGroupsByDepartmentId = async (id: number) => {
        const response = await makeRequest(() => CompetencyGroupApi.getGroupsByDepartmentId(id, fetchMeta.value), true);
        if (response) {
            groups.value = response.data.items;
            totalPages.value = response.data.meta.total_pages;
        }
    };

    const createGroup = async (payload: CompetencyGroup) => {
        await makeRequest(() => CompetencyGroupApi.create(payload));
        await reloadData();
    };

    const updateGroup = async (payload: CompetencyGroupFormPayload, initialState: CompetencyGroup) => {
        const { id, competencies, ...updatePayload } = payload;
        const apiCalls: AxiosPromise[] = [];

        apiCalls.push(CompetencyGroupApi.update(id, updatePayload));

        const difference = getArrayDifference(initialState.competencies, competencies);

        appendUpdateCalls({
            difference,
            entityId: id,
            addFn: () => ({}) as AxiosPromise,
            removeFn: (entityId, itemId) => CompetencyGroupApi.removeCompetencyFromGroup(entityId, itemId),
            apiCalls,
        });

        if (apiCalls.length > 0) {
            await makeRequest(() => Promise.all(apiCalls));
        }

        await reloadData();
    };

    const deleteGroup = async (id: number) => {
        await makeRequest(() => CompetencyGroupApi.delete(id));
        await reloadData();
    };

    return {
        groups,
        currentGroupDetails,
        isLoading,
        isOptionsLoading,
        error,
        fetchMeta,
        totalPages,
        departmentId,
        reloadData,
        fetchAllGroups,
        fetchGroupById,
        createGroup,
        updateGroup,
        deleteGroup,
        departmentOptions,
        fetchDialogOptions,
    };
});
