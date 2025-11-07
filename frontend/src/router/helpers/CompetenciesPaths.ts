export const getCompetenciesPaths = (routeNames: [string, string]) => {
    return [
        {
            path: '',
            name: routeNames[0],
            component: () => import('@/pages/admin/CompetencyPage.vue'),
            props: true,
        },
        {
            path: ':competencyId',
            name: routeNames[1],
            component: () => import('@/pages/admin/SkillsPage.vue'),
            props: true,
            meta: {
                breadcrumb: (name: string) => name,
                storeKey: 'competency',
                paramName: 'competencyId',
            },
        },
    ];
};
