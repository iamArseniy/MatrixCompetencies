import { createTooltipCellRenderer } from '@common/columns/table/cellRenderer';

import type { ColumnDef } from '@/common/columns/table/types';

export abstract class ColumnStrategy<TData extends object> {
    public columnDef: ColumnDef<TData>;
    protected title: string;

    constructor(id: keyof TData | 'actions') {
        this.title = String(id).charAt(0).toUpperCase() + String(id).slice(1);
        this.columnDef = {
            id: String(id),
            accessorKey: id === 'actions' ? undefined : (id as any),
        };
    }

    public setTitle(title: string): void {
        this.title = title;
    }

    public getTitle(): string {
        return this.title;
    }

    public abstract buildHeader(): void;

    public buildCell(): void {
        this.columnDef.cell = (props) => createTooltipCellRenderer(props.getValue(), props.table);
    }
}
