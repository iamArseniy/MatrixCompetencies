import api from './base.ts';

export default class MatrixApi {
    static async getMatrix(payload: any) {
        return api.post('/matrix/department', payload);
    }
    static async exportMatrix(payload: any, config: any = {}) {
        return api.post('/matrix/export', payload, {
            responseType: 'blob',
            ...config,
        });
    }
}
