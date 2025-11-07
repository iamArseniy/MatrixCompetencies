import { Pencil, Trash2 } from 'lucide-vue-next';
import { type VNode, h } from 'vue';

import type { TableMeta } from '@/common/columns/table/types';
import { LUButton } from '@/components/lu';

import { ColumnStrategy } from '../base/ColumnStrategy';

interface ActionsOptions {
    canEdit?: boolean;
    canDelete?: boolean;
}

export class ActionsColumnStrategy<TData extends object> extends ColumnStrategy<TData> {
    private readonly options: ActionsOptions;

    constructor(id: keyof TData | 'actions', options?: ActionsOptions) {
        super(id);
        this.options = {
            canEdit: options?.canEdit ?? true,
            canDelete: options?.canDelete ?? true,
        };
    }

    public buildHeader(): void {
        this.columnDef.header = () => h('div', { class: 'text-center' }, this.title || 'Действия');
    }

    public buildCell(): void {
        this.columnDef.cell = ({ row, table }) => {
            const meta = table.options.meta as TableMeta<TData>;
            const buttons: VNode[] = [];
            const buttonClasses =
                'flex h-9 w-9 items-center justify-center rounded-md bg-zinc-800 text-zinc-50 transition-colors hover:bg-zinc-700 disabled:bg-zinc-600 disabled:opacity-50 disabled:cursor-not-allowed';

            if (this.options.canEdit && meta?.onEdit && meta.isRowEditable) {
                const isEditable = meta.isRowEditable(row.original);
                buttons.push(
                    h(
                        LUButton,
                        {
                            class: buttonClasses,
                            onClick: (e: MouseEvent) => {
                                e.stopPropagation();
                                meta.onEdit?.(row.original);
                            },
                            disabled: !isEditable,
                        },
                        () => h(Pencil, { class: 'h-4 w-4' })
                    )
                );
            }
            if (this.options.canDelete && meta?.onDelete && meta.isRowDeletable) {
                const isDeletable = meta.isRowDeletable(row.original);
                buttons.push(
                    h(
                        LUButton,
                        {
                            class: buttonClasses,
                            onClick: (e: MouseEvent) => {
                                e.stopPropagation();
                                meta.onDelete?.(row.original);
                            },
                            disabled: !isDeletable,
                        },
                        () => h(Trash2, { class: 'h-4 w-4' })
                    )
                );
            }

            return h('div', { class: 'data-table__actions flex w-full items-center justify-center gap-x-2' }, buttons);
        };
    }
}