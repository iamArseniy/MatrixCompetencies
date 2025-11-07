import { defineStore } from 'pinia';
import { ref } from 'vue';

import TestQuestionsApi from '@/api/requests/testQuestions.ts';
import type { TestQuestion } from '@/common/types/exercise/question.ts';
import { useFetch } from '@/composables/useFetch.ts';
import useFetchMeta from '@/composables/useFetchMeta.ts';

export const useTestQuestionsStore = defineStore('testsQuestion', () => {
    const testQuestions = ref<TestQuestion[]>([]);
    const { isLoading, error, makeRequest } = useFetch();

    const options = {
        onUpdate: () => fetchTestQuestions(),
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const fetchTestQuestions = async () => {
        const response = await makeRequest(() => TestQuestionsApi.getAllTestQuestions());
        testQuestions.value = response.data.items ?? response.data;
        if (response.data.meta) {
            totalPages.value = response.data.meta.total_pages;
        }
    };

    return {
        testQuestions,
        isLoading,
        error,
        fetchMeta,
        totalPages,
        reloadData,
        fetchTestQuestions,
    };
});
