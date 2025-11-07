import { computed } from 'vue';

import type { Breadcrumb, UseBrowseBreadcrumbsArgs } from '@/common/types/breadcrumb';
import { useAuthStore } from '@/store/AuthStore';
import { useBrowseStore } from '@/store/BrowseStore';

export function useBrowseBreadcrumbs({
    selectedGroupId,
    selectedCompetencyId,
    selectedSkillId,
}: UseBrowseBreadcrumbsArgs) {
    const authStore = useAuthStore();
    const browseStore = useBrowseStore();

    const breadcrumbs = computed((): Breadcrumb[] => {
        const crumbs: Breadcrumb[] = [];
        const departmentName = authStore.user?.department?.name;

        if (departmentName) {
            crumbs.push({ name: departmentName, path: '/browse' });
        }

        const group = selectedGroupId.value
            ? browseStore.competencyGroups.find((g) => g.id === Number(selectedGroupId.value))
            : null;
        if (group) {
            crumbs.push({ name: group.name, path: `/browse/${group.id}` });
        }

        const competency = selectedCompetencyId.value
            ? browseStore.competencies.find((c) => c.id === Number(selectedCompetencyId.value))
            : null;
        if (group && competency) {
            crumbs.push({ name: competency.name, path: `/browse/${group.id}/competency/${competency.id}` });
        }

        const skill = selectedSkillId.value
            ? browseStore.skills.find((s) => s.id === Number(selectedSkillId.value))
            : null;
        if (skill) {
            crumbs.push({ name: skill.name });
        }
        return crumbs;
    });

    return { breadcrumbs };
}
