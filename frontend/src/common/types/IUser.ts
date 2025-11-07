import type { RolesEnum } from '@common/types/roles.enum.ts';

export interface IUser {
    firstName: string;
    lastName: string;
    patronymic: string;
    email: string;
    id: number;
    position: string;
    image: string;
    roles: RolesEnum[];
    department?: {
        id: number;
        name: string;
    };
}
