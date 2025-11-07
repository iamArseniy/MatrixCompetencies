<template>
    <div class="department-page">
        <TableLayout
            v-model:fetch-meta="store.fetchMeta"
            :total-pages="store.totalPages"
            :data="store.departments"
            :columns="DepartmentColumns"
            :layout-config="layoutConfig"
            :is-submitting="store.isLoading"
            :dialog-config="{ create: 'createDepartment', edit: 'editDepartment' }"
            @delete-submit="handleDelete"
            @row-click="handleRowClick"
        />
    </div>
</template>
<script setup lang="ts">
import { DepartmentColumns } from '@common/columns/admin/DepartmentColumns';
import type { Department } from '@common/types/department/department';
import type { LayoutConfig } from '@common/types/table/layoutConfig';
import TableLayout from '@components/tables/TableLayout.vue';
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';

import { useDepartmentStore } from '@/store/DepartmentStore';

const store = useDepartmentStore();
const router = useRouter();

onMounted(() => {
    store.reloadData();
});

const layoutConfig: LayoutConfig = {
    title: 'Отделы',
    createButtonText: 'Создать отдел',
    showCrumbs: true,
    showFilterButton: false,
};

const handleRowClick = (item: Department) => {
    router.push({ name: 'admin-department-groups-view', params: { departmentId: item.id } });
};

const handleDelete = async (id: number) => {
    await store.deleteDepartment(id);
};
</script>
<style lang="scss" scoped>
.department-page {
    width: 100%;
    height: 100%;
}
</style>
