import type { MatrixResponse } from '@common/types/matrix.ts';
import { useFetch } from '@composables/useFetch.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import MatrixApi from '@/api/matrix.ts';

export const useMatrixStore = defineStore('matrix', () => {
    const matrix = ref<MatrixResponse>({} as MatrixResponse);
    const { isLoading, error, makeRequest } = useFetch();

    async function fetchMatrixForDepartment(payload: Record<string, any>): Promise<MatrixResponse> {
        const response = await makeRequest(() => MatrixApi.getMatrix(payload));
        matrix.value = response.data as MatrixResponse;
        return response.data as MatrixResponse;
    }
    async function exportMatrix(payload: Record<string, any>): Promise<void> {
        const response = await MatrixApi.exportMatrix(payload, {
            responseType: 'blob',
        });
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'matrix.xlsx');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    return {
        matrix,
        fetchMatrixForDepartment,
        exportMatrix,
        isLoading,
        error,
    };
});
