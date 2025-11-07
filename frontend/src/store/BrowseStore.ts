import { defineStore } from 'pinia';
import { ref } from 'vue';

import CompetencyApi from '@/api/requests/competency';
import CompetencyGroupApi from '@/api/requests/competencyGroup';
import SkillApi from '@/api/requests/skills';
import type { Competency } from '@/common/types/competency/competency';
import type { CompetencyGroup } from '@/common/types/competencyGroup/competencyGroup';
import type { Skill } from '@/common/types/skill/skills';
import { useFetch } from '@/composables/useFetch';

export const useBrowseStore = defineStore('browse', () => {
    const { isLoading, makeRequest } = useFetch();

    const competencyGroups = ref<CompetencyGroup[]>([]);
    const competencies = ref<Competency[]>([]);
    const skills = ref<Skill[]>([]);

    async function fetchAllBrowseData(force = false) {
        if (competencyGroups.value.length > 0 && !force) {
            return;
        }

        const response = await makeRequest(() =>
            Promise.all([CompetencyGroupApi.getAll(), CompetencyApi.getAll(), SkillApi.getAll()])
        );

        if (response) {
            const [competencyGroupsRes, competenciesRes, skillsRes] = response;
            competencyGroups.value = competencyGroupsRes.data.items;
            competencies.value = competenciesRes.data.items;
            skills.value = skillsRes.data.items;
        }
    }

    return {
        competencyGroups,
        competencies,
        skills,
        isLoading,
        fetchAllBrowseData,
    };
});
