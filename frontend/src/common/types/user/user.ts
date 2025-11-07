import type { DepartmentInfo } from '@common/types/competencyGroup/competencyGroup.ts';

import type { RolesEnum } from '@common/types/roles.enum.ts';

import type { Tag } from '@common/types/tag/tag';


import type { ResponseMeta } from '../util/responseMeta.ts';

export interface User {
    id: number;
    lastName: string;
    firstName: string;
    patronymic: string | null;
    position: string;
    roles: RolesEnum[];
    email: string;
    password?: string;
    department: DepartmentInfo | null;
    tags: Tag[];
    image: string | null;
}

export interface UsersResponse {
    items: User[];
    meta: ResponseMeta;
}

export interface UserCreatePayload {
    email: string;
    firstName: string;
    lastName: string;
    patronymic?: string;
    position: string;
    password: string;
    department_id?: number | null;
    role: RolesEnum;
}

export interface UserUpdatePayload {
    firstName?: string;
    lastName?: string;
    patronymic?: string;
    position?: string;
    department_id?: number;
    role?: RolesEnum;
}

export type UserFormValues = {
    lastName: string;
    firstName: string;
    patronymic?: string;
    position: string;
    role: string;
    email: string;
    password?: string;
    department_id: string | null;
};
