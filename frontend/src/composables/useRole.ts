import { computed, ref } from 'vue';

import { RolesEnum } from '@/common/types/roles.enum.ts';
import { useAuthStore } from '@/store/AuthStore.ts';

export default function useRole() {
    const authStore = useAuthStore();

    const role = ref(authStore.role);

    const isAdmin = computed(() => role.value === RolesEnum.ROLE_ADMIN);
    const isLead = computed(() => role.value === RolesEnum.ROLE_LEAD);
    const isUser = computed(() => role.value === RolesEnum.ROLE_EMPLOYEE);
    const isAdminLead = computed(() => isAdmin.value || isLead.value);

    return { isAdmin, isLead, isUser, isAdminLead, role };
}
