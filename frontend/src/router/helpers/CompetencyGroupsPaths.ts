export const getCompetencyGroupPaths = (routeNames: [string, string, string]) => {
    return [
        {
            path: '',
            name: routeNames[0],
            component: () => import('@/pages/admin/CompetencyGroupPage.vue'),
            props: true,
        },
        {
            path: ':groupId',
            props: true,
            meta: {
                breadcrumb: (name: string) => name,
                storeKey: 'competencyGroup',
                paramName: 'groupId',
            },
            children: [
                {
                    path: '',
                    name: routeNames[1],
                    component: () => import('@/pages/admin/CompetencyPage.vue'),
                    props: true,
                },
                {
                    path: 'competencies/:competencyId',
                    name: routeNames[2],
                    component: () => import('@/pages/admin/SkillsPage.vue'),
                    props: true,
                    meta: {
                        breadcrumb: (name: string) => name,
                        storeKey: 'competency',
                        paramName: 'competencyId',
                    },
                },
            ],
        },
    ];
};
