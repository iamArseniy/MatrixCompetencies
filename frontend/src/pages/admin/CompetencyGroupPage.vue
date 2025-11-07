<template>
    <div class="competency-group-page">
        <TableLayout
            v-model:fetch-meta="store.fetchMeta"
            :total-pages="store.totalPages"
            :data="store.groups"
            :columns="competencyGroupColumns"
            :layout-config="layoutConfig"
            :is-submitting="store.isLoading"
            :dialog-config="{ create: 'createCompetencyGroup', edit: 'editCompetencyGroup' }"
            :entity-info="entityInfo"
            @delete-submit="handleDelete"
            @row-click="handleRowClick"
        />
    </div>
</template>
<script setup lang="ts">
import { competencyGroupColumns } from '@common/columns/admin/CompetencyGroupColumns.ts';
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { Entity } from '@common/types/table/EntityInfo.ts';
import TableLayout from '@components/tables/TableLayout.vue';
import { computed, onMounted } from 'vue';
import { onBeforeRouteUpdate, useRouter } from 'vue-router';

import { useCompetencyGroupStore } from '@/store/CompetencyGroupStore.ts';
import { useDepartmentStore } from '@/store/DepartmentStore.ts';

const store = useCompetencyGroupStore();
const departmentStore = useDepartmentStore();
const router = useRouter();

const props = defineProps<{
    departmentId?: string;
}>();

onBeforeRouteUpdate((to) => {
    store.departmentId = to.params.departmentId ? Number(to.params.departmentId) : null;
    store.reloadData();
});

onMounted(() => {
    store.departmentId = props.departmentId ? Number(props.departmentId) : null;
    store.reloadData();
});

const layoutConfig = {
    title: 'Группы Компетенций',
    createButtonText: 'Создать группу',
    showCrumbs: true,
    showFilterButton: false,
};

const entityInfo = computed((): Entity => {
    if (!props.departmentId) return null;
    const details = departmentStore.currentDepartmentDetails;
    if (!details) return null;

    let description = details.description ?? '';
    const userCount = details.users?.length;
    if (userCount !== undefined) {
        description += `${description ? ' | ' : ''}Участников: ${userCount}`;
    }

    return {
        name: details.name,
        description: description,
    };
});

const handleRowClick = (item: CompetencyGroup) => {
    if (props.departmentId) {
        router.push({
            name: 'admin-department-competencies-view',
            params: {
                departmentId: props.departmentId,
                groupId: item.id,
            },
        });
    } else {
        router.push({
            name: 'admin-group-view',
            params: {
                groupId: item.id,
            },
        });
    }
};

const handleDelete = async (id: number) => {
    await store.deleteGroup(id);
};
</script>
<style lang="scss" scoped>
.competency-group-page {
    width: 100%;
    height: 100%;
}
</style>
