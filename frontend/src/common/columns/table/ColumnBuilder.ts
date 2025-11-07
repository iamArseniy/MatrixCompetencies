import { BoldDecorator } from './builder/decorators/concrete/BoldDecorator';
import { ClickableDecorator } from './builder/decorators/concrete/ClickableDecorator';
import { CustomCellDecorator } from './builder/decorators/concrete/CustomCellDecorator';
import type { ColumnStrategy } from './builder/strategies/base/ColumnStrategy';
import { ActionsColumnStrategy } from './builder/strategies/concrete/ActionsColumnStrategy';
import { ColumnStrategyFactory } from './builder/strategies/factory/ColumnStrategyFactory';
import type { CellRenderer, ColumnDef } from './types';

export class ColumnBuilder<TData extends object> {
    private strategy: ColumnStrategy<TData>;

    private readonly id: keyof TData | 'actions';

    constructor(id: keyof TData | 'actions') {
        this.id = id;
        this.strategy = ColumnStrategyFactory.create(id, 'standard');
    }

    public withTitle(title: string): this {
        this.strategy.setTitle(title);
        return this;
    }

    public sortable(): this {
        const title = this.strategy.getTitle();
        this.strategy = ColumnStrategyFactory.create(this.id, 'sortable');
        this.strategy.setTitle(title);
        return this;
    }

    public clickable(classes = 'cursor-pointer'): this {
        this.strategy = new ClickableDecorator(this.strategy, classes);
        return this;
    }

    public rowClickable(): this {
        if (!(this.strategy.columnDef as any).meta) {
            (this.strategy.columnDef as any).meta = {};
        }
        (this.strategy.columnDef.meta as any).isRowClickable = true;
        return this;
    }

    public bold(): this {
        this.strategy = new BoldDecorator(this.strategy);
        return this;
    }

    public withCell(renderer: CellRenderer<TData>): this {
        this.strategy = new CustomCellDecorator(this.strategy, renderer);
        return this;
    }

    public asActions(options?: { canEdit?: boolean; canDelete?: boolean }): this {
        const title = this.strategy.getTitle();
        this.strategy = new ActionsColumnStrategy<TData>(this.id as 'actions', options);
        this.strategy.setTitle(title);
        return this;
    }

    public build(): ColumnDef<TData> {
        this.strategy.buildHeader();
        this.strategy.buildCell();
        return this.strategy.columnDef;
    }
}
