import { AccessTokenErrors, BackendErrors, BackendTokenErrors, Errors } from '@common/Errors.ts';
import { AxiosHeaders } from 'axios';

import api from '@/api/base.ts';

const delay = (ms: number) => new Promise((resolve) => setTimeout(resolve, ms));

export const requestUse = (config: any, store: any) => {
    if (config.url == 'auth/login' || config.url == 'auth/refresh') {
        return config;
    }
    const headers: AxiosHeaders = new AxiosHeaders({
        ...config.headers,
        Authorization: `Bearer ${store.at}`,
    });

    return {
        ...config,
        headers,
    };
};

export const responseUse = async (error: any, store: any) => {
    if (error.response && error.response.status === 401) {
        if (AccessTokenErrors.includes(error.response.data.message)) {
            let doRefresh = true;
            while (store.isRefreshing) {
                doRefresh = false;
                await delay(100);
            }
            if (doRefresh) await store.refresh();
            return api(error.config);
        } else if (BackendTokenErrors.includes(error.response.data.message)) {
            await store.redirectLogin();
            store.$reset();
            return Promise.reject(error.response.data.message);
        } else if (error.response.data.message === BackendErrors.USER_NOT_FOUND) {
            return Promise.reject(Errors.USER_NOT_FOUND);
        } else {
            console.log('Error, dont know why, error message - ', error.response.data.message);
            await store.redirectLogin();
            store.$reset();
            return Promise.reject(error.response.data.message);
        }
    }
    if (error.response && error.response.status === 403) {
        await store.redirectNotAuthorized();
        return;
    }
    return Promise.reject(error);
};
