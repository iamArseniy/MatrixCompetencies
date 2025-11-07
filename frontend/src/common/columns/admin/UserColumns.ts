import { ColumnBuilder } from '@/common/columns/table/ColumnBuilder';
import type { User } from '@/common/types/user/user';
import UserAvatarCell from '@/components/columnCells/UserAvatarCell.vue';
import UserDepartmentCell from '@/components/columnCells/UserDepartmentCell.vue';
import UserFullNameCell from '@/components/columnCells/UserFullNameCell.vue';
import UserRoleCell from '@/components/columnCells/UserRoleCell.vue';

export const UserColumns = [
    new ColumnBuilder<User>('image').withTitle('').withCell(UserAvatarCell).build(),

    new ColumnBuilder<User>('lastName').withTitle('ФИО').sortable().withCell(UserFullNameCell).build(),

    new ColumnBuilder<User>('roles').withTitle('Роль').withCell(UserRoleCell).build(),

    new ColumnBuilder<User>('department').withTitle('Отдел').withCell(UserDepartmentCell).build(),

    new ColumnBuilder<User>('actions').withTitle('Действия').asActions().build(),
];
