import type { ColumnStrategy } from '../base/ColumnStrategy';
import { ActionsColumnStrategy } from '../concrete/ActionsColumnStrategy';
import { SortableColumnStrategy } from '../concrete/SortableColumnStrategy';
import { StandardColumnStrategy } from '../concrete/StandardColumnStrategy';

export class ColumnStrategyFactory {
    public static create<TData extends object>(
        id: keyof TData | 'actions',
        type: 'standard' | 'sortable' | 'actions'
    ): ColumnStrategy<TData> {
        switch (type) {
            case 'sortable':
                return new SortableColumnStrategy<TData>(id);
            case 'actions':
                return new ActionsColumnStrategy<TData>(id);
            case 'standard':
            default:
                return new StandardColumnStrategy<TData>(id);
        }
    }
}
