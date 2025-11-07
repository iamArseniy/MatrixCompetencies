import api from './base.ts';

export default class ImageApi {
    static async uploadImage(file: File) {
        const formData = new FormData();
        formData.append('image', file);
        const { data } = await api.post('/image/uploads', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        return data;
    }
}
