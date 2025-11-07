import type { GradingNotification } from '@common/types/gradingNotification.ts';
import MessageCell from '@components/columnCells/MessageCell.vue';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const GradingNotificationColumns = [
    new ColumnBuilder<GradingNotification>('message')
        .withTitle('Сообщение')
        .withCell(MessageCell)
        .rowClickable()
        .build(),

    new ColumnBuilder<GradingNotification>('userScore').withTitle('Оценка').build(),

    new ColumnBuilder<GradingNotification>('date').withTitle('Дата').build(),
];
