<template>
    <div class="flex w-full flex-col gap-4 overflow-hidden">
        <BaseTableCardSkeleton v-if="isLoading" />

        <template v-else-if="table.getRowModel().rows?.length">
            <div
                v-for="row in table.getRowModel().rows"
                :key="row.id"
                class="relative flex w-full flex-col overflow-hidden rounded-md border bg-white p-4 shadow-sm"
                :class="{ 'cursor-pointer': isAnyRowClickable }"
                @click="handleRowClick(row.original)"
            >
                <div class="absolute right-4 top-4 flex-shrink-0">
                    <template v-for="cell in row.getVisibleCells()">
                        <div v-if="cell.column.id === 'actions'" :key="cell.id">
                            <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                        </div>
                    </template>
                </div>
                <div class="min-w-0 max-w-[330px] overflow-hidden pr-20">
                    <div
                        v-for="cell in row.getVisibleCells().filter((c) => c.column.id !== 'actions')"
                        :key="cell.id"
                        class="min-w-0 overflow-hidden"
                    >
                        <div
                            class="truncate pb-1 text-xs font-medium uppercase text-gray-500 [&_button:hover]:bg-transparent [&_button]:-ml-0 [&_button]:p-0 [&_svg]:hidden"
                        >
                            <FlexRender :render="cell.column.columnDef.header" :props="cell.getContext()" />
                        </div>
                        <div class="overflow-wrap-anywhere text-sm">
                            <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <template v-else>
            <div class="w-full py-10 text-center text-gray-500">Нет данных.</div>
        </template>
    </div>
</template>

<script setup lang="ts" generic="TData">
import BaseTableCardSkeleton from '@components/tables/skeletons/BaseTableCardSkeleton.vue';
import { type ColumnDef, FlexRender, getCoreRowModel, useVueTable } from '@tanstack/vue-table';
import { computed } from 'vue';

const { data, columns, isRowEditable, isRowDeletable, isLoading } = defineProps<{
    columns: ColumnDef<TData>[];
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
