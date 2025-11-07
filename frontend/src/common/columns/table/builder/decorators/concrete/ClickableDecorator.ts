import { h } from 'vue';

import type { ColumnStrategy } from '@/common/columns/table/builder/strategies/base/ColumnStrategy';
import type { TableMeta } from '@/common/columns/table/types';

import { ColumnDecorator } from '../base/ColumnDecorator';

export class ClickableDecorator<TData extends object> extends ColumnDecorator<TData> {
    private readonly classes: string;

    constructor(wrapped: ColumnStrategy<TData>, classes: string) {
        super(wrapped);
        this.classes = classes;
    }

    public buildHeader(): void {
        this.wrapped.buildHeader();
    }

    public buildCell(): void {
        this.wrapped.buildCell();
        const originalCell = this.columnDef.cell;

        this.columnDef.cell = (props) => {
            const meta = props.table.options.meta as TableMeta<TData>;
            const cellContent =
                typeof originalCell === 'function'
                    ? originalCell(props)
                    : originalCell ?? String(props.row.original[this.columnDef.id as keyof TData] ?? '');

            if (meta?.onCellClick) {
                return h(
                    'div',
                    {
                        class: this.classes,
                        onClick: (e: MouseEvent) => {
                            e.stopPropagation();
                            meta.onCellClick?.(props.row.original);
                        },
                    },
                    [cellContent]
                );
            }
            return cellContent;
        };
    }
}