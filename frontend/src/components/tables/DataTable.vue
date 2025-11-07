<template>
    <div class="flex h-full w-full flex-col">
        <div class="overflow-auto rounded-md border">
            <LUTable class="w-full table-fixed">
                <LUTableHeader>
                    <LUTableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
                        <LUTableHead
                            v-for="header in headerGroup.headers"
                            :key="header.id"
                            class="px-6 py-3 text-left"
                            :class="{
                                'w-[100px]': header.column.id === 'actions',
                                'w-[80px]': header.column.id === 'image',
                            }"
                        >
                            <FlexRender
                                v-if="!header.isPlaceholder"
                                :render="header.column.columnDef.header"
                                :props="header.getContext()"
                            />
                        </LUTableHead>
                    </LUTableRow>
                </LUTableHeader>
                <LUTableBody>
                    <TableSkeleton v-if="isLoading" :colspan="columns.length" :rows="rows" />
                    <template v-else-if="table.getRowModel().rows?.length">
                        <LUTableRow
                            v-for="row in table.getRowModel().rows"
                            :key="row.id"
                            :data-state="row.getIsSelected() && 'selected'"
                            :class="{ 'cursor-pointer': isAnyRowClickable }"
                            @click="handleRowClick(row.original)"
                        >
                            <LUTableCell v-for="cell in row.getVisibleCells()" :key="cell.id" class="px-6 py-4">
                                <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                            </LUTableCell>
                        </LUTableRow>
                    </template>
                    <template v-else>
                        <LUTableRow>
                            <LUTableCell :colspan="columns.length" class="h-24 text-center"> Нет данных. </LUTableCell>
                        </LUTableRow>
                    </template>
                </LUTableBody>
            </LUTable>
        </div>
    </div>
</template>

<script setup lang="ts" generic="TData">
import { LUTable, LUTableBody, LUTableCell, LUTableHead, LUTableHeader, LUTableRow } from '@lu';
import { type ColumnDef, FlexRender, getCoreRowModel, useVueTable } from '@tanstack/vue-table';
import { computed } from 'vue';

import TableSkeleton from '@/components/tables/skeletons/TableSkeleton.vue';

const { data, columns, isRowEditable, isRowDeletable, isLoading } = defineProps<{
    columns: ColumnDef<TData>[];
    rows?: number;
    data: TData[];
    isLoading?: boolean;
    isRowEditable?: (item: TData) => boolean;
    isRowDeletable?: (item: TData) => boolean;
}>();

const emit = defineEmits<{
    edit: [item: TData];
    delete: [item: TData];
    sort: [column: ColumnDef<TData>];
    'cell-click': [item: TData];
    'row-click': [item: TData];
}>();

const isAnyRowClickable = computed(() => columns.some((col) => (col as any).meta?.isRowClickable));

const handleRowClick = (item: TData) => {
    if (isAnyRowClickable.value) {
        emit('row-click', item);
    }
};

const table = useVueTable({
    get data() {
        return data;
    },
    get columns() {
        return columns;
    },
    meta: {
        onEdit: (item: TData) => emit('edit', item),
        onDelete: (item: TData) => emit('delete', item),
        onCellClick: (item: TData) => emit('cell-click', item),
        onSort: (column: ColumnDef<TData>) => emit('sort', column),
        isRowEditable: isRowEditable,
        isRowDeletable: isRowDeletable,
    },
    getCoreRowModel: getCoreRowModel(),
});
</script>
