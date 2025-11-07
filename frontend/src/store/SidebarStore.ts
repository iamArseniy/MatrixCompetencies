import { adminSidebar, getLeadSidebar, userSidebar } from '@common/sidebarItems.ts';
import useRole from '@composables/useRole.ts';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import { useAuthStore } from '@/store/AuthStore.ts';

export const useSidebarStore = defineStore(
    'sidebar',
    () => {
        const isSidebarCollapsed = ref(true);
        const isTablesCollapsed = ref(true);
        const isExtraCollapsed = ref(true);
        const activePage = ref('');
        const isMobile = ref(false);

        const authStore = useAuthStore();
        const departmentId = authStore.user?.department?.id ?? 0;
        const { isAdmin, isLead } = useRole();

        const sidebarItems = computed(() =>
            isAdmin.value ? adminSidebar : isLead.value ? getLeadSidebar(departmentId) : userSidebar
        );

        const $reset = () => {
            isSidebarCollapsed.value = true;
            isTablesCollapsed.value = true;
            isExtraCollapsed.value = true;
            isMobile.value = false;
            activePage.value = '';
        };

        return {
            isSidebarCollapsed,
            isTablesCollapsed,
            isExtraCollapsed,
            sidebarItems,
            activePage,
            isMobile,
            $reset,
        };
    },
    {
        persist: [
            {
                pick: ['isSidebarCollapsed', 'isTablesCollapsed', 'isExtraCollapsed', 'isMobile'],
                storage: localStorage,
            },
            {
                pick: ['activePage'],
                storage: sessionStorage,
            },
        ],
    }
);
