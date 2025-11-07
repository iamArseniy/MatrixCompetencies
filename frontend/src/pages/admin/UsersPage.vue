<template>
    <div class="users-page">
        <TableLayout
            v-model:fetch-meta="store.fetchMeta"
            :total-pages="store.totalPages"
            :data="store.users"
            :columns="UserColumns"
            :layout-config="layoutConfig"
            :is-submitting="store.isLoading || departmentStore.isLoading"
            :dialog-config="dialogConfig"
            @delete-submit="handleDelete"
        />
    </div>
</template>
<script setup lang="ts">
import { RolesEnum } from '@common/types/roles.enum.ts';
import { onMounted } from 'vue';

import { UserColumns } from '@/common/columns/admin/UserColumns';
import type { DialogConfig } from '@/common/types/table/dialogConfig.ts';
import type { LayoutConfig } from '@/common/types/table/layoutConfig';
import type { User } from '@/common/types/user/user';
import TableLayout from '@/components/tables/TableLayout.vue';
import { useDepartmentStore } from '@/store/DepartmentStore';
import { useUserStore } from '@/store/UserStore.ts';

const store = useUserStore();
const departmentStore = useDepartmentStore();

onMounted(() => {
    store.reloadData();
});

const layoutConfig: LayoutConfig<User> = {
    title: 'Пользователи',
    createButtonText: 'Добавить пользователя',
    showFilterButton: false,
    rowActions: {
        isEditable: (user) => !user.roles?.includes(RolesEnum.ROLE_ADMIN),
        isDeletable: (user) => !user.roles?.includes(RolesEnum.ROLE_ADMIN),
    },
};

const dialogConfig: DialogConfig = {
    create: 'createUser',
    edit: 'editUser',
};

const handleDelete = async (id: number) => {
    await store.deleteUser(id);
};
</script>
<style scoped lang="scss">
.users-page {
    width: 100%;
    height: 100%;
}
</style>
