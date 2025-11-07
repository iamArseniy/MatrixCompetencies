import { COMPETENCYGROUP, DEPARTMENT, SKILL } from '@common/consts/NameOfEntity.ts';
import useRole from '@composables/useRole.ts';
import LoginPage from '@pages/LoginPage.vue';
import { type RouteRecordRaw, createRouter, createWebHistory } from 'vue-router';

import { getCompetenciesPaths } from '@/router/helpers/CompetenciesPaths.ts';
import { getCompetencyGroupPaths } from '@/router/helpers/CompetencyGroupsPaths.ts';
import { useAuthStore } from '@/store/AuthStore.ts';
import { useSidebarStore } from '@/store/SidebarStore.ts';

const routes: RouteRecordRaw[] = [
    {
        path: '/login',
        name: 'login',
        component: LoginPage,
        meta: { hideSidebar: true },
    },
    {
        path: '/',
        name: 'home',
        component: () => import('@pages/HomePage.vue'),
    },
    {
        path: '/exercise/:id',
        name: 'exercise',
        component: () => import('@pages/user/ExercisePage.vue'),
        props: (route) => ({
            id: route.params.id,
        }),
    },
    {
        path: '/exercise/:id/title',
        name: 'exercise-title',
        component: () => import('@pages/user/ExerciseTitlePage.vue'),
        props: (route) => ({
            id: route.params.id,
        }),
    },
    {
        path: `/exercise-runs/:runId`,
        name: 'exercise',
        component: () => import('@pages/user/ExerciseRunPage.vue'),
        props: (route) => ({
            runId: route.params.runId,
        }),
    },
    {
        path: '/browse',
        name: 'browse',
        component: () => import('@pages/user/ExercisesListPage.vue'),
        props: true,
        alias: [
            '/browse/:groupId',
            '/browse/:groupId/competency/:competencyId',
            '/browse/:groupId/competency/:competencyId/skill/:skillId',
        ],
        meta: { userRequired: true },
    },
    {
        path: '/profile/:id',
        name: 'profile',
        component: () => import('@pages/admin/ProfileUserPage.vue'),
        props: (route) => ({
            id: Number(route.params.id),
        }),
        meta: { adminLeadRequired: true },
    },
    {
        path: '/profile',
        name: 'my_profile',
        component: () => import('@pages/admin/ProfileUserPage.vue'),
        meta: { userRequired: true },
    },
    {
        path: '/notifications',
        name: 'notifications',
        component: () => import('@pages/admin/NotificationsPage.vue'),
        meta: { adminLeadRequired: true },
    },
    {
        path: '/settings/hotkeys',
        name: 'hotkey-settings',
        component: () => import('@pages/admin/HotkeySettingsPage.vue'),
        meta: { breadcrumb: 'Горячие клавиши' },
    },
    {
        path: '/testConstructor/:id?',
        name: 'testConstructor',
        component: () => import('@pages/admin/TestConstructorPage.vue'),
        props: true,
    },
    {
        path: '/taskConstructor/:id?',
        name: 'taskConstructor',
        component: () => import('@pages/admin/TaskConstructorPage.vue'),
        props: true,
    },
    {
        path: '/exercisesPool',
        name: 'exercises-pool',
        component: () => import('@/pages/admin/ExercisesPoolPage.vue'),
    },
    {
        path: '/matrix',
        name: 'matrix',
        component: () => import('@/pages/admin/MatrixPage.vue'),
    },
    {
        path: '/admin',
        name: 'admin',
        redirect: '/admin/departments',
        meta: { adminLeadRequired: true },
        children: [
            {
                path: 'users',
                name: 'admin-users-all',
                component: () => import('@pages/admin/UsersPage.vue'),
                meta: {
                    breadcrumb: 'Пользователи',
                },
            },
            {
                path: 'skills',
                name: 'admin-skills-all',
                component: () => import('@pages/admin/SkillsPage.vue'),
                meta: { breadcrumb: SKILL },
            },
            {
                path: 'tags',
                name: 'admin-tags',
                component: () => import('@pages/admin/TagsPage.vue'),
                meta: { breadcrumb: 'Тэги' },
            },
            {
                path: 'groups',
                meta: { breadcrumb: COMPETENCYGROUP },
                children: getCompetencyGroupPaths(['admin-groups', 'admin-group-view', 'admin-skills-nested']),
            },
            {
                path: 'competencies',
                children: getCompetenciesPaths(['admin-competencies-all', 'admin-competency-view']),
            },
            {
                path: 'settings',
                name: 'admin settings panel',
                component: () => import('@pages/admin/HotkeySettingsPage.vue'),
            },
            {
                path: 'departments',
                meta: { breadcrumb: DEPARTMENT },
                children: [
                    {
                        path: '',
                        name: 'admin-departments',
                        component: () => import('@pages/admin/DepartmentsPage.vue'),
                    },
                    {
                        path: ':departmentId',
                        props: true,
                        meta: {
                            breadcrumb: (name: string) => name,
                            storeKey: 'department',
                            paramName: 'departmentId',
                        },
                        children: [
                            {
                                path: '',
                                name: 'admin-department-groups-view',
                                component: () => import('@pages/admin/CompetencyGroupPage.vue'),
                                props: true,
                            },
                            {
                                path: 'groups/:groupId',
                                props: true,
                                meta: {
                                    breadcrumb: (name: string) => name,
                                    storeKey: 'competencyGroup',
                                    paramName: 'groupId',
                                },
                                children: [
                                    {
                                        path: '',
                                        name: 'admin-department-competencies-view',
                                        component: () => import('@/pages/admin/CompetencyPage.vue'),
                                        props: true,
                                    },
                                    {
                                        path: 'competencies/:competencyId',
                                        name: 'admin-department-skills-view',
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
                        ],
                    },
                ],
            },
        ],
    },
    {
        path: '/testConstructor',
        name: 'testConstructor',
        component: () => import('@pages/admin/TestConstructorPage.vue'),
        meta: { adminLeadRequired: true },
    },
    {
        path: '/taskConstructor',
        name: 'taskConstructor',
        component: () => import('@pages/admin/TaskConstructorPage.vue'),
        meta: { adminLeadRequired: true },
    },
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

router.beforeEach((to, from) => {
    const sidebarStore = useSidebarStore();
    const authStore = useAuthStore();
    const { isAdminLead, isUser } = useRole();
    sidebarStore.activePage = to.path;

    const isAdminLeadRequired = to.meta.adminLeadRequired;
    const isUserRequired = to.meta.userRequired;
    if (isAdminLeadRequired && !isAdminLead.value) return '/';
    if (isUserRequired && !isUser.value) return '/notifications';
    if (authStore.isAuthenticated && to.path === '/login') return from.path;
    if (!authStore.isAuthenticated && to.path !== '/login') return '/login';
});

export default router;
