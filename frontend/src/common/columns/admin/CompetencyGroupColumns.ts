import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const competencyGroupColumns = [
    new ColumnBuilder<CompetencyGroup>('name').withTitle('Название').sortable().bold().rowClickable().build(),

    new ColumnBuilder<CompetencyGroup>('actions').withTitle('Действия').asActions().build(),
];
