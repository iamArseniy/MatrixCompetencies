<template>
    <div class="competency-page">
        <TableLayout
            v-model:fetch-meta="store.fetchMeta"
            :total-pages="store.totalPages"
            :data="store.competencies"
            :columns="competencyColumns"
            :layout-config="layoutConfig"
            :is-submitting="store.isLoading"
            :dialog-config="{ create: 'createCompetency', edit: 'editCompetency' }"
            :entity-info="entityInfo"
            @delete-submit="handleDelete"
            @row-click="handleRowClick"
        />
    </div>
</template>
<script setup lang="ts">
import { competencyColumns } from '@common/columns/admin/CompetencyColumns.ts';
import type { Competency } from '@common/types/competency/competency.ts';
import type { Entity } from '@common/types/table/EntityInfo.ts';
import type { LayoutConfig } from '@common/types/table/layoutConfig.ts';
import TableLayout from '@components/tables/TableLayout.vue';
import { computed, onMounted } from 'vue';
import { onBeforeRouteUpdate, useRouter } from 'vue-router';

import { useCompetencyGroupStore } from '@/store/CompetencyGroupStore.ts';
import { useCompetencyStore } from '@/store/CompetencyStore.ts';

const store = useCompetencyStore();
const competencyGroupStore = useCompetencyGroupStore();
const router = useRouter();

const props = defineProps<{
    groupId?: string;
    departmentId?: string;
}>();

onBeforeRouteUpdate((to) => {
    store.groupId = to.params.groupId ? Number(to.params.groupId) : null;
    store.reloadData();
});

onMounted(() => {
    store.groupId = props.groupId ? Number(props.groupId) : null;
    store.reloadData();
});

const layoutConfig: LayoutConfig = {
    title: 'Компетенции',
    createButtonText: 'Создать компетенцию',
    showCrumbs: true,
};

const entityInfo = computed((): Entity => {
    if (!props.groupId) return null;
    return {
        name: competencyGroupStore.currentGroupDetails?.name,
        description: competencyGroupStore.currentGroupDetails?.description,
    };
});

const handleRowClick = (item: Competency) => {
    if (props.departmentId && props.groupId) {
        router.push({
            name: 'admin-department-skills-view',
            params: {
                departmentId: props.departmentId,
                groupId: props.groupId,
                competencyId: item.id,
            },
        });
    } else if (props.groupId) {
        router.push({
            name: 'admin-skills-nested',
            params: {
                groupId: props.groupId,
                competencyId: item.id,
            },
        });
    } else {
        router.push({
            name: 'admin-competency-view',
            params: {
                competencyId: item.id,
            },
        });
    }
};

const handleDelete = async (id: number) => {
    await store.deleteCompetency(id);
};
</script>
<style lang="scss" scoped>
.competency-page {
    width: 100%;
    height: 100%;
}
</style>
