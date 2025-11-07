import type { IUser } from '@common/types/IUser.ts';

export type LoginResponse = {
    user: IUser;
    token: string;
};

export type RefreshResponse = {
    token: string;
};
