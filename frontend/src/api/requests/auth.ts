import type { LoginPayload } from '@common/types/auth/loginPayload.ts';
import type { LoginResponse, RefreshResponse } from '@common/types/auth/loginResponse.ts';

import api from '../base.ts';

export default class AuthApi {
    static async login(payload: LoginPayload) {
        return api.post<LoginResponse>('auth/login', payload);
    }

    static async logout() {
        return api.post('auth/logout');
    }

    static async refresh() {
        return api.post<RefreshResponse>('auth/refresh');
    }
}
