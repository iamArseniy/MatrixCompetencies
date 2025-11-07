import type { Skill, SkillCreatePayload, SkillUpdatePayload } from '@common/types/skill/skills.ts';
import { useFetch } from '@composables/useFetch.ts';
import useFetchMeta from '@composables/useFetchMeta.ts';
import { useSelectOptions } from '@composables/useSelectOptions.ts';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import CompetencyApi from '@/api/requests/competency';
import ExerciseApi from '@/api/requests/exercise';
import SkillApi from '@/api/requests/skills.ts';
import type { Competency } from '@/common/types/competency/competency';
import { getArrayDifference } from '@/composables/useArrayDifference';
import { useCompetencyStore } from '@/store/CompetencyStore.ts';

export const useSkillStore = defineStore('Skill', () => {
    const skills = ref<Skill[]>([]);
    const currentSkillDetails = ref<Skill | null>(null);
    const competencyId = ref<number | null>(null);
    const competencyStore = useCompetencyStore();

    const allCompetencies = ref<Competency[]>([]);
    const allSkills = ref<Skill[]>([]);

    const { isLoading, error, makeRequest } = useFetch();
    const { isLoading: isOptionsLoading, makeRequest: makeOptionsRequest } = useFetch();

    const options = {
        onUpdate: () => fetchSkills(),
        id: competencyId,
        onUpdateWithId: async (compId: number) => {
            await fetchSkillsByCompetencyId(compId);
            await competencyStore.fetchCompetencyById(compId);
        },
        catchRoute: '/admin/skills',
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const competencyOptions = useSelectOptions(allCompetencies);
    const skillOptionsForSelect = useSelectOptions(allSkills);
    const sourceInitialSkills = computed(() => currentSkillDetails.value?.exercises);
    const initialSkillOptionsForEdit = useSelectOptions(sourceInitialSkills);

    async function fetchDialogOptions(force = false) {
        if (allCompetencies.value.length > 0 && allSkills.value.length > 0 && !force) return;
        const response = await makeOptionsRequest(() =>
            Promise.all([CompetencyApi.getAllWithoutPagination(), SkillApi.getAllWithoutPagination()])
        );
        if (response) {
            const [competenciesRes, skillsRes] = response;
            allCompetencies.value = competenciesRes.data.items;
            allSkills.value = skillsRes.data.items;
        }
    }

    const fetchSkills = async () => {
        const response = await makeRequest(() => SkillApi.getAll(fetchMeta.value), true);
        if (response) {
            totalPages.value = response.data.meta.total_pages;
            skills.value = response.data.items;
        }
    };

    const fetchSkillById = async (id: number) => {
        const response = await makeRequest(() => SkillApi.getById(id));
        if (response) {
            currentSkillDetails.value = response.data;
        }
    };

    const fetchSkillsByCompetencyId = async (id: number) => {
        const response = await makeRequest(() => SkillApi.getSkillsByCompetencyId(id, fetchMeta.value), true);
        if (response) {
            totalPages.value = response.data.meta.total_pages;
            skills.value = response.data.items;
        }
    };

    const createSkill = async (payload: SkillCreatePayload) => {
        await makeRequest(() => SkillApi.create(payload));
        await reloadData();
    };

    const updateSkill = async (id: number, payload: { exercises?: number[] } & SkillUpdatePayload) => {
        const { exercises, ...updatePayload } = payload;
        await makeRequest(() => SkillApi.update(id, updatePayload), true);

        if (exercises !== undefined) {
            const initialExercisesResponse = await makeRequest(() => ExerciseApi.getExerciseBySkillId(id));
            const initialExerciseIds = (initialExercisesResponse?.data ?? []).map((ex: { id: number }) => ex.id);

            const difference = getArrayDifference(
                initialExerciseIds.map((exId: number) => ({ id: exId })),
                exercises
            );

            if (difference.toRemove.length > 0) {
                const removalPromises = difference.toRemove.map((exerciseId) =>
                    makeRequest(() => ExerciseApi.delete(exerciseId))
                );
                await Promise.all(removalPromises);
            }
        }
        await reloadData();
    };

    const deleteSkill = async (id: number) => {
        await makeRequest(() => SkillApi.delete(id));
        await reloadData();
    };

    return {
        skills,
        currentSkillDetails,
        isLoading,
        isOptionsLoading,
        error,
        fetchMeta,
        totalPages,
        competencyId,
        reloadData,
        fetchSkills,
        fetchSkillById,
        createSkill,
        updateSkill,
        deleteSkill,
        fetchSkillsByCompetencyId,
        competencyOptions,
        fetchDialogOptions,
        skillOptionsForSelect,
        initialSkillOptionsForEdit,
    };
});
