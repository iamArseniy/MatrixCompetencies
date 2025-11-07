import type { IUser } from '@common/types/IUser.ts';
import type { LoginPayload } from '@common/types/auth/loginPayload.ts';
import { RolesEnum } from '@common/types/roles.enum.ts';
import { useFetch } from '@composables/useFetch.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

import AuthApi from '@/api/requests/auth.ts';
import UserStore from '@/api/requests/user.ts';
import { useSidebarStore } from '@/store/SidebarStore.ts';

export const useAuthStore = defineStore(
    'auth',
    () => {
        const isAuthenticated = ref(false);
        const role = ref(RolesEnum.ROLE_EMPLOYEE);
        const at = ref('');
        const user = ref<IUser>({} as IUser);
        const isRefreshing = ref(false);

        const sidebarStore = useSidebarStore();
        const router = useRouter();

        const { isLoading, error, makeRequest, resetFetch } = useFetch();

        const login = async (payload: LoginPayload) => {
            const response = await makeRequest(() => AuthApi.login(payload), true);
            user.value = response.data.user;
            role.value = user.value.roles[0];
            at.value = response.data.token;
            isAuthenticated.value = true;
            await router.replace('/');
        };

        const updateUser = async () => {
            const response = await makeRequest(() => UserStore.getCurrentUser());
            user.value = response.data;
        };

        const logout = async () => {
            await redirectLogin();
            await makeRequest(() => AuthApi.logout());
            $reset();
        };

        const refresh = async () => {
            isRefreshing.value = true;
            const response = await makeRequest(() => AuthApi.refresh());
            isRefreshing.value = false;
            at.value = response.data.token;
        };

        const $reset = () => {
            user.value = {} as IUser;
            role.value = RolesEnum.ROLE_EMPLOYEE;
            at.value = '';
            isRefreshing.value = false;
            isAuthenticated.value = false;
            error.value = '';
            sidebarStore.$reset();
            resetFetch();
        };

        const redirectLogin = async () => {
            isAuthenticated.value = false;
            await router.replace('/login');
        };

        const redirectNotAuthorized = async () => {
            if (role.value === RolesEnum.ROLE_EMPLOYEE) {
                await router.replace('/browse');
            } else {
                await router.replace('/notifications');
            }
        };

        return {
            isAuthenticated,
            isRefreshing,
            isLoading,
            role,
            user,
            error,
            at,
            login,
            logout,
            refresh,
            $reset,
            redirectLogin,
            redirectNotAuthorized,
            updateUser,
        };
    },
    {
        persist: {
            pick: ['isAuthenticated', 'role', 'at', 'user', 'currentRefreshes'],
        },
    }
);
