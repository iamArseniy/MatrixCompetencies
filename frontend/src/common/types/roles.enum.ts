export enum RolesEnum {
    ROLE_EMPLOYEE = 'ROLE_EMPLOYEE',
    ROLE_LEAD = 'ROLE_LEAD',
    ROLE_ADMIN = 'ROLE_ADMIN',
}

export const roleToDisplayMap = {
    [RolesEnum.ROLE_ADMIN]: 'Админ',
    [RolesEnum.ROLE_LEAD]: 'Тимлид',
    [RolesEnum.ROLE_EMPLOYEE]: 'Работник',
} as const;

export type UserRoleDisplay = (typeof roleToDisplayMap)[keyof typeof roleToDisplayMap];

export const displayToRoleMap = Object.fromEntries(
    Object.entries(roleToDisplayMap).map(([enumValue, displayValue]) => [displayValue, enumValue])
) as Record<UserRoleDisplay, keyof typeof RolesEnum>;

export const userRoles = ['Админ', 'Работник', 'Тимлид'] as const;
