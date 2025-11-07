import type { Department } from '@common/types/department/department.ts';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';
import TeamLeadCell from '@/components/columnCells/TeamLeadCell.vue';

export const DepartmentColumns = [
    new ColumnBuilder<Department>('name').withTitle('Название').sortable().bold().rowClickable().build(),
    new ColumnBuilder<Department>('lead').withTitle('Team-lead').withCell(TeamLeadCell).build(),
    new ColumnBuilder<Department>('usersCount').withTitle('Количество участников').sortable().build(),
    new ColumnBuilder<Department>('actions').withTitle('Действия').asActions().build(),
];
