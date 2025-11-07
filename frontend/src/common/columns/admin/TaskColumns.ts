import type { ExercisePool } from '@common/types/pool/exercisePool.ts';
import type { Task } from '@common/types/task.ts';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const TaskColumns = [
    new ColumnBuilder<ExercisePool>('name').withTitle('Название').sortable().build(),

    new ColumnBuilder<ExercisePool>('skill').withTitle('Навык').sortable().build(),

    new ColumnBuilder<ExercisePool>('competency').withTitle('Компетенция').sortable().build(),

    new ColumnBuilder<ExercisePool>('actions').withTitle('Действия').asActions().build(),
];
