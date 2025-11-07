import type { Competency } from '@common/types/competency/competency.ts';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const competencyColumns = [
    new ColumnBuilder<Competency>('name').withTitle('Название').sortable().bold().rowClickable().build(),

    new ColumnBuilder<Competency>('type').withTitle('Тип').sortable().build(),

    new ColumnBuilder<Competency>('actions').withTitle('Действия').asActions().build(),
];
