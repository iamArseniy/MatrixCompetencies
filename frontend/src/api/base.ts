import axios, { type AxiosInstance } from 'axios';

// const BASE_URL: string = 'https://dmitrij_martynov.intern.shire.local/api';
const BASE_URL: string = 'https://arsenij_baranov.intern.shire.local/api';
// const BASE_URL: string = 'https://ramazan_nuriev.intern.shire.local/api';

const api: AxiosInstance = axios.create({
    baseURL: BASE_URL,
    headers: {
        'Content-Type': 'application/json',
    },
    timeout: 10000,
    withCredentials: true,
});
export default api;
