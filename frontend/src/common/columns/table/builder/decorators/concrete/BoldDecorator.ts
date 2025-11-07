import { createTooltipCellRenderer } from '@/common/columns/table/cellRenderer';

import { ColumnDecorator } from '../base/ColumnDecorator';

export class BoldDecorator<TData extends object> extends ColumnDecorator<TData> {
    public buildHeader(): void {
        this.wrapped.buildHeader();
    }

    public buildCell(): void {
        this.columnDef.cell = (props) => createTooltipCellRenderer(props.getValue(), props.table, 'font-medium');
    }
}
