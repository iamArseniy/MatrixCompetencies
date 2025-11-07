import AutomaticDynamicCell from '@components/columnCells/ManualAutomaticScore/AutomaticDynamicCell.vue';
import AutomaticScoreCell from '@components/columnCells/ManualAutomaticScore/AutomaticScoreCell.vue';
import ManualScoreNameCell from '@components/columnCells/ManualAutomaticScore/ManualScoreNameCell.vue';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder.ts';
import type { SkillScore } from '@/common/types/skillScore.ts';

export const AutomaticSkillsColumns = [
    new ColumnBuilder<SkillScore>('skill').withTitle('Навык').withCell(ManualScoreNameCell).build(),

    new ColumnBuilder<SkillScore>('score')
        .withTitle('Оценка')
        .withCell(AutomaticScoreCell)
        .clickable('cursor-pointer p-3')
        .build(),

    new ColumnBuilder<SkillScore>('dynamics').withTitle('Рост').withCell(AutomaticDynamicCell).build(),
];
