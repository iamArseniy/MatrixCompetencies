import { useFetch } from '@composables/useFetch.ts';
import useFetchMeta from '@composables/useFetchMeta.ts';
import { useSelectOptions } from '@composables/useSelectOptions.ts';
import type { AxiosPromise } from 'axios';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import CompetencyApi from '@/api/requests/competency.ts';
import CompetencyGroupApi from '@/api/requests/competencyGroup';
import type { Competency } from '@/common/types/competency/competency.ts';
import type { CompetencyGroup } from '@/common/types/competencyGroup/competencyGroup';
import { appendUpdateCalls } from '@/composables/useApiCallManager';
import { getArrayDifference } from '@/composables/useArrayDifference';
import { useCompetencyGroupStore } from '@/store/CompetencyGroupStore.ts';

export const useCompetencyStore = defineStore('competency', () => {
    const competencies = ref<Competency[]>([]);
    const currentCompetencyDetails = ref<Competency | null>(null);
    const groupId = ref<number | null>(null);
    const competencyGroupStore = useCompetencyGroupStore();
    const competenciesWithoutPagination = ref<Competency[]>([]);
    const allCompetencyGroups = ref<CompetencyGroup[]>([]);

    const { isLoading, error, makeRequest } = useFetch();
    const { isLoading: isOptionsLoading, makeRequest: makeOptionsRequest } = useFetch();

    const options = {
        onUpdate: () => fetchAllCompetencies(),
        id: groupId,
        onUpdateWithId: async (grId: number) => {
            await fetchCompetenciesByGroupId(grId);
            await competencyGroupStore.fetchGroupById(grId);
        },
        catchRoute: '/admin/competencies',
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const competencyGroupOptions = useSelectOptions(allCompetencyGroups);
    const competencyWithoutPaginationOptions = useSelectOptions(competenciesWithoutPagination);

    async function fetchDialogOptions(force = false) {
        if (allCompetencyGroups.value.length > 0 && !force) return;
        const competencyGroupsRes = await makeOptionsRequest(() => CompetencyGroupApi.getAllWithoutPagination());
        if (competencyGroupsRes) {
            allCompetencyGroups.value = competencyGroupsRes.data.items;
        }
    }

    const fetchCompetenciesWithoutPagination = async () => {
        const response = await makeRequest(() => CompetencyApi.getAllWithoutPagination());
        competenciesWithoutPagination.value = response.data;
    };

    const fetchAllCompetencies = async () => {
        const response = await makeRequest(() => CompetencyApi.getAll(fetchMeta.value));
        if (response) {
            competencies.value = response.data.items;
            totalPages.value = response.data.meta.total_pages;
        }
    };

    const fetchCompetencyById = async (id: number) => {
        const response = await makeRequest(() => CompetencyApi.getById(id));
        if (response) {
            currentCompetencyDetails.value = response.data;
        }
    };

    const fetchCompetenciesByGroupId = async (id: number) => {
        const response = await makeRequest(
            () => CompetencyApi.getAllCompetencyByCompetencyGroupId(id, fetchMeta.value),
            true
        );
        if (response) {
            competencies.value = response.data.items;
            totalPages.value = response.data.meta.total_pages;
        }
    };

    const createCompetency = async (payload: Competency) => {
        await makeRequest(() => CompetencyApi.create(payload));
        await reloadData();
    };

    const updateCompetency = async (payload: Competency & { skills?: number[] }, initialState: Competency) => {
        const { id, skills } = payload;
        const apiCalls: AxiosPromise[] = [];

        apiCalls.push(CompetencyApi.update(id, payload));

        const difference = getArrayDifference(initialState.skills, skills);

        appendUpdateCalls({
            difference,
            entityId: id,
            addFn: () => ({}) as AxiosPromise,
            removeFn: (entityId, itemId) => CompetencyApi.removeSkillFromCompetency(entityId, itemId),
            apiCalls,
        });

        if (apiCalls.length > 0) {
            await makeRequest(() => Promise.all(apiCalls));
        }
        await reloadData();
    };

    const deleteCompetency = async (id: number) => {
        await makeRequest(() => CompetencyApi.delete(id));
        await reloadData();
    };

    return {
        competencies,
        currentCompetencyDetails,
        isLoading,
        isOptionsLoading,
        error,
        groupId,
        fetchMeta,
        totalPages,
        reloadData,
        fetchAllCompetencies,
        fetchCompetencyById,
        createCompetency,
        updateCompetency,
        deleteCompetency,
        competencyGroupOptions,
        fetchDialogOptions,
        fetchCompetenciesWithoutPagination,
        competencyWithoutPaginationOptions,
        competenciesWithoutPagination,
    };
});
