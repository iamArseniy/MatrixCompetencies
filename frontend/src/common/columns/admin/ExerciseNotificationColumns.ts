import type { Notification } from '@common/types/notification.ts';
import ExerciseMessageCell from '@components/columnCells/ExerciseMessageCell.vue';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const ExerciseNotificationColumns = [
    new ColumnBuilder<Notification>('message')
        .withTitle('Сообщение')
        .withCell(ExerciseMessageCell)
        .rowClickable()
        .build(),

    new ColumnBuilder<Notification>('date').withTitle('Дата').build(),

    new ColumnBuilder<Notification>('actions').withTitle('Действия').asActions({ canEdit: false }).build(),
];
