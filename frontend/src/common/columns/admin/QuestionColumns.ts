import type { Task } from '@common/types/task.ts';
import type { Question } from '@common/types/task.ts';
import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';
import DirectionBadgeCell from '@/components/columnCells/DirectionBadgeCell.vue';

export const QuestionColumns = [
    new ColumnBuilder<Task>('body').withTitle('Вопрос').sortable().build(),

    new ColumnBuilder<Task>('direction').withTitle('Навык').sortable().build(),

    new ColumnBuilder<Task>('competency').withTitle('Компетенция').sortable().build(),

    new ColumnBuilder<Task>('actions').withTitle('Действия').asActions().build(),
];