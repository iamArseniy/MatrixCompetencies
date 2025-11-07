import type { Skill } from '@common/types/skill/skills.ts';
import CompetencyCellInSkills from '@components/columnCells/CompetencyCellInSkills.vue';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';
import PriorityCell from '@/components/columnCells/PriorityCell.vue';

export const AdminSkillColumns = [
    new ColumnBuilder<Skill>('name').withTitle('Навык').sortable().bold().build(),

    new ColumnBuilder<Skill>('competency').withTitle('Компетенция').withCell(CompetencyCellInSkills).build(),

    new ColumnBuilder<Skill>('priority').withTitle('Приоритет').sortable().withCell(PriorityCell).build(),

    new ColumnBuilder<Skill>('actions').withTitle('Действия').asActions().build(),
];

export const AdminSkillColumnsWithoutCompetency = [
    new ColumnBuilder<Skill>('name').withTitle('Навык').sortable().bold().build(),

    new ColumnBuilder<Skill>('priority').withTitle('Приоритет').sortable().withCell(PriorityCell).build(),

    new ColumnBuilder<Skill>('actions').withTitle('Действия').asActions().build(),
];
