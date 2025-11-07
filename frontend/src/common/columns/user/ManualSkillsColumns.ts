import ManualDynamicCell from '@components/columnCells/ManualAutomaticScore/ManualDynamicCell.vue';
import ManualScoreCell from '@components/columnCells/ManualAutomaticScore/ManualScoreCell.vue';
import ManualScoreNameCell from '@components/columnCells/ManualAutomaticScore/ManualScoreNameCell.vue';
import ManualStatusCell from '@components/columnCells/ManualAutomaticScore/ManualStatusCell.vue';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder.ts';
import type { SkillScore } from '@/common/types/skillScore.ts';

export const ManualSkillsColumns = [
    new ColumnBuilder<SkillScore>('skill').withTitle('Навык').withCell(ManualScoreNameCell).build(),

    new ColumnBuilder<SkillScore>('score')
        .withTitle('Оценка')
        .withCell(ManualScoreCell)
        .clickable('cursor-pointer p-3')
        .build(),

    new ColumnBuilder<SkillScore>('status').withTitle('Статус').withCell(ManualStatusCell).build(),

    new ColumnBuilder<SkillScore>('dynamics').withTitle('Рост').withCell(ManualDynamicCell).build(),
];
