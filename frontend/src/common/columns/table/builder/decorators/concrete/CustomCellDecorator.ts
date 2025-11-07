import { LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';
import { h } from 'vue';

import type { ColumnStrategy } from '@/common/columns/table/builder/strategies/base/ColumnStrategy';
import type { CellRenderer, RenderFunction } from '@/common/columns/table/types';
import { getMaxTextLength } from '@/lib/utils';

import { ColumnDecorator } from '../base/ColumnDecorator';

export class CustomCellDecorator<TData extends object> extends ColumnDecorator<TData> {
    private readonly renderer: CellRenderer<TData>;

    constructor(wrapped: ColumnStrategy<TData>, renderer: CellRenderer<TData>) {
        super(wrapped);
        this.renderer = renderer;
    }

    public buildHeader(): void {
        this.wrapped.buildHeader();
    }

    public buildCell(): void {
        this.columnDef.cell = (props) => {
            const { row, table } = props;
            const maxTextLength = getMaxTextLength(table.getVisibleFlatColumns().length);

            let cellContent;
            if (typeof this.renderer === 'function') {
                cellContent = (this.renderer as RenderFunction<TData>)({ row });
            } else {
                cellContent = h(this.renderer, { data: row.original, maxLength: maxTextLength });
            }

            const rawValue = row.original[this.columnDef.id as keyof TData];
            const textValue = String(rawValue ?? '');
            const isTooLong = textValue.length > maxTextLength;

            if (isTooLong) {
                return h(LUTooltip, { delayDuration: 100 }, () => [
                    h(LUTooltipTrigger, { asChild: true }, () => cellContent),
                    h(
                        LUTooltipContent,
                        { class: 'max-w-xs break-words border-zinc-800 bg-zinc-900 p-2 text-zinc-50' },
                        () => h('p', textValue)
                    ),
                ]);
            }

            return cellContent;
        };
    }
}
