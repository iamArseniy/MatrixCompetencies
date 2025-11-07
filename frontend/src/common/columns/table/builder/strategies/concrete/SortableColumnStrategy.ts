import type { TableMeta } from '@common/columns/table/types.ts';
import { ArrowUpDown } from 'lucide-vue-next';
import { h } from 'vue';

import { LUButton } from '@/components/lu';

import { ColumnStrategy } from '../base/ColumnStrategy';

export class SortableColumnStrategy<TData extends object> extends ColumnStrategy<TData> {
    public buildHeader(): void {
        this.columnDef.header = ({ column, table }) => {
            const meta = table.options.meta as TableMeta<TData>;
            return h(
                LUButton,
                {
                    variant: 'ghost',
                    class: '-ml-4',
                    onClick: () => {
                        meta.onSort?.(column);
                    },
                },
                () => [h('span', this.title), h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })]
            );
        };
    }

    public buildCell(): void {}
}
