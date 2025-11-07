import type { Notification } from '@common/types/notification.ts';

import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';

export const NotificationColumns = [
    new ColumnBuilder<Notification>('message').withTitle('Сообщение').build(),

    new ColumnBuilder<Notification>('date').withTitle('Дата').build(),

    new ColumnBuilder<Notification>('actions').withTitle('Действия').asActions().build(),
];
