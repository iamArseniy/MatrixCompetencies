import { ColumnStrategy } from '../base/ColumnStrategy';

export class StandardColumnStrategy<TData extends object> extends ColumnStrategy<TData> {
    public buildHeader(): void {
        this.columnDef.header = this.title;
    }

    public buildCell(): void {}
}
