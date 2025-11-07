import type { ColumnDef, HeaderContext, Row } from '@tanstack/vue-table';
import type { Component, VNode } from 'vue';

export type RenderFunction<TData> = (props: { row: Row<TData> }) => VNode | string;

export type CellComponent<TData> = Component & { props?: { data: TData } };

export type CellRenderer<TData> = RenderFunction<TData> | CellComponent<TData>;

export interface TableMeta<TData> {
    onEdit?: (item: TData) => void;
    onDelete?: (item: TData) => void;
    onCellClick?: (item: TData) => void;
    onSort?: (column: ColumnDef<TData>) => void;
    isRowEditable?: (item: TData) => boolean;
    isRowDeletable?: (item: TData) => boolean;
}

export type { ColumnDef, HeaderContext, Row };
