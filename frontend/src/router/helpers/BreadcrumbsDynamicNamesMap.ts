import { COMPETENCY, COMPETENCYGROUP, DEPARTMENT } from '@common/consts/NameOfEntity.ts';

import { useCompetencyGroupStore } from '@/store/CompetencyGroupStore';
import { useCompetencyStore } from '@/store/CompetencyStore';
import { useDepartmentStore } from '@/store/DepartmentStore.ts';

export const breadcrumbsDynamicNamesMap = new Map<string, (id: string) => Promise<string>>([
    [
        'competencyGroup',
        async (id: string) => {
            const store = useCompetencyGroupStore();
            await store.fetchGroupById(Number(id));
            return store.currentGroupDetails?.name ?? `${COMPETENCYGROUP} #${id}`;
        },
    ],
    [
        'competency',
        async (id: string) => {
            const store = useCompetencyStore();
            await store.fetchCompetencyById(Number(id));
            return store.currentCompetencyDetails?.name ?? `${COMPETENCY} #${id}`;
        },
    ],
    [
        'department',
        async (id: string) => {
            const store = useDepartmentStore();
            await store.fetchDepartmentById(Number(id));
            return store.currentDepartmentDetails?.name ?? `${DEPARTMENT} #${id}`;
        },
    ],
]);
