<template>
    <TableLayout
        :data="props.data"
        :columns="TestCompletionHistoryColumns"
        :layout-config="config"
        class="history-table"
    />
</template>

<script setup lang="ts">
import { TestCompletionHistoryColumns } from '@common/columns/user/TestCompletionHistoryColumns.ts';
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';
import TableLayout from '@components/tables/TableLayout.vue';

const props = defineProps<{
    data: ExerciseHistory[];
}>();

const config = {
    title: '',
    createButtonText: '',
    showFilterButton: true,
    hideCreateButton: true,
    hideTitle: true,
};

// const handleRowClick = (id) => {
//     router.push(`/exersiceRun/${id}`)
// }
</script>

<style scoped>
.history-table {
    padding: 0 10px 0 0;
}
</style>
