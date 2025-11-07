import { ColumnStrategy } from '@/common/columns/table/builder/strategies/base/ColumnStrategy';

export abstract class ColumnDecorator<TData extends object> extends ColumnStrategy<TData> {
    protected wrapped: ColumnStrategy<TData>;

    constructor(wrapped: ColumnStrategy<TData>) {
        super(wrapped.columnDef.id as keyof TData);
        this.wrapped = wrapped;
        this.columnDef = wrapped.columnDef;
        this.title = wrapped.getTitle();
    }
}
