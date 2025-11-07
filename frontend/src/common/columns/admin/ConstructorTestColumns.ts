import type { ConstructorTest } from '@common/types/constructorTest.ts';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';
import DirectionBadgeCell from '@/components/columnCells/DirectionBadgeCell.vue';
import type { Test } from '@common/types/test.ts';

export const ConstructorTestColumns = [
    // new ColumnBuilder<ConstructorTest>('id').withTitle('№ Теста').sortable().build(),
    //
    // new ColumnBuilder<ConstructorTest>('direction')
    //     .withTitle('Направление')
    //     .sortable()
    //     .withCell(DirectionBadgeCell)
    //     .build(),
    //
    // new ColumnBuilder<ConstructorTest>('actions').withTitle('Действия').asActions().build(),

    new ColumnBuilder<Test>('name').withTitle('Название').sortable().build(),

    new ColumnBuilder<Test>('direction').withTitle('Навык').sortable().build(),

    new ColumnBuilder<Test>('competency').withTitle('Компетенция').sortable().build(),

    new ColumnBuilder<Test>('actions').withTitle('Действия').asActions().build(),
];
