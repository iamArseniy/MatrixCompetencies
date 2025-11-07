<template>
    <div class="admin-skill-page w-full max-w-none">
        <TableLayout
            v-model:fetch-meta="store.fetchMeta"
            :total-pages="store.totalPages"
            :data="store.skills"
            :columns="columns"
            :layout-config="layoutConfig"
            :is-submitting="store.isLoading"
            :dialog-config="dialogConfig"
            :entity-info="entityInfo"
            @delete-submit="handleDelete"
        />
    </div>
</template>
<script setup lang="ts">
import { AdminSkillColumns, AdminSkillColumnsWithoutCompetency } from '@common/columns/admin/AdminSkillColumns';
import type { Entity } from '@common/types/table/EntityInfo.ts';
import type { DialogConfig } from '@common/types/table/dialogConfig.ts';
import type { LayoutConfig } from '@common/types/table/layoutConfig.ts';
import TableLayout from '@components/tables/TableLayout.vue';
import { computed, onMounted } from 'vue';
import { onBeforeRouteUpdate } from 'vue-router';

import { useCompetencyStore } from '@/store/CompetencyStore.ts';
import { useSkillStore } from '@/store/SkillStore.ts';

const props = defineProps<{
    competencyId?: string;
}>();

const store = useSkillStore();
const competencyStore = useCompetencyStore();

onBeforeRouteUpdate((to) => {
    store.competencyId = to.params.competencyId ? Number(to.params.competencyId) : null;
    store.reloadData();
});

onMounted(() => {
    store.competencyId = props.competencyId ? Number(props.competencyId) : null;
    store.reloadData();
});

const entityInfo = computed((): Entity | null => {
    if (!props.competencyId) return null;
    return {
        name: competencyStore.currentCompetencyDetails?.name,
        description: competencyStore.currentCompetencyDetails?.description,
    };
});

const isFilteredMode = computed(() => !!props.competencyId);

const columns = computed(() => {
    return isFilteredMode.value ? AdminSkillColumnsWithoutCompetency : AdminSkillColumns;
});

const layoutConfig: LayoutConfig = {
    title: 'Навыки',
    createButtonText: 'Создать навык',
    showCrumbs: true,
    showFilterButton: false,
};

const dialogConfig: DialogConfig = {
    create: 'createSkill',
    edit: 'editSkill',
};

const handleDelete = async (id: number) => {
    await store.deleteSkill(id);
};
</script>
