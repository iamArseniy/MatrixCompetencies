import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';
import ExerciseCompletionDate from '@components/columnCells/ExerciseCompletion/ExerciseCompletionDate.vue';
import ExerciseCompletionName from '@components/columnCells/ExerciseCompletion/ExerciseCompletionName.vue';
import ExerciseCompletionScore from '@components/columnCells/ExerciseCompletion/ExerciseCompletionScore.vue';
import ExerciseCompletionStatus from '@components/columnCells/ExerciseCompletion/ExerciseCompletionStatus.vue';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const TestCompletionHistoryColumns = [
    new ColumnBuilder<ExerciseHistory>('name')
        .withTitle('Название задания')
        .sortable()
        .withCell(ExerciseCompletionName)
        .build(),

    new ColumnBuilder<ExerciseHistory>('status')
        .withTitle('Статус')
        .sortable()
        .withCell(ExerciseCompletionStatus)
        .build(),

    new ColumnBuilder<ExerciseHistory>('result')
        .withTitle('Оценка')
        .sortable()
        .withCell(ExerciseCompletionScore)
        .build(),

    new ColumnBuilder<ExerciseHistory>('startedAt')
        .withTitle('Дата')
        .sortable()
        .withCell(ExerciseCompletionDate)
        .build(),
];
