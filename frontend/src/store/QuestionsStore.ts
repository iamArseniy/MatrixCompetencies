import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { Meta } from '@common/types/util/meta.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import { useFetch } from '@composables/useFetch.ts';
import useFetchMeta from '@composables/useFetchMeta.ts';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import QuestionsApi from '@/api/questions.ts';
import ImageApi from '@/api/util.ts';

export const useQuestionsStore = defineStore('questions', () => {
    const questions = ref<TestQuestion[]>([]);
    const questionsCorrect = ref<TestQuestion[]>([]);
    const randomQuestions = ref<TestQuestion[]>([]);
    const meta = ref<Meta | null>(null);
    const currentQuestionsDetails = ref<TestQuestion | null>(null);
    const imagePath = ref<string | null>(null);
    const newQuestionId = ref<number | null>(null);

    const { isLoading, error, makeRequest } = useFetch();

    const options = {
        onUpdate: () => fetchAllQuestions(),
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const fetchAllQuestions = async () => {
        questions.value = [];
        const response = await makeRequest(() => QuestionsApi.getAll(fetchMeta.value));
        questions.value = response.data.items;
        totalPages.value = response.data.meta.total_pages;
    };

    // const fetchAllQuestionsCorrect = async () => {
    //     questionsCorrect.value = [];
    //     const response = await makeRequest(QuestionsApi.getAllCorrect(fetchMeta.value));
    //     questionsCorrect.value = response.data.items;
    //     totalPages.value = response.data.meta.total_pages;
    // };

    const fetchRandomQuestions = async (skillId: number) => {
        const response = await makeRequest(() => QuestionsApi.getRandom(skillId));
        randomQuestions.value = response.data;
    };

    const fetchQuestionById = async (id: number) => {
        currentQuestionsDetails.value = null;
        const response = await makeRequest(() => QuestionsApi.getById(id));
        currentQuestionsDetails.value = response.data;
    };

    const fetchQuestionWithRightById = async (id: number) => {
        currentQuestionsDetails.value = null;
        const response = await makeRequest(() => QuestionsApi.getWithCorrectById(id));
        currentQuestionsDetails.value = response.data;
    };

    const createQuestion = async (payload: TestQuestion) => {
        const response = await makeRequest(() => QuestionsApi.create(payload));
        newQuestionId.value = response.data.id;
        await reloadData();
    };

    const updateQuestion = async (payload: TestQuestion) => {
        await makeRequest(() => QuestionsApi.update(payload.id, payload));
        await reloadData();
    };

    const deleteQuestion = async (id: number) => {
        await makeRequest(() => QuestionsApi.delete(id));
        await reloadData();
    };

    const uploadImage = async (image: File) => {
        const response = await makeRequest(() => ImageApi.uploadImage(image));
        imagePath.value = response.imagePath;
        return response.imagePath;
    };

    const questionOptions = computed((): SelectOption[] => {
        return questions.value.map((q: TestQuestion) => ({ value: q.id, label: q.text }));
    });

    return {
        questions,
        currentQuestionsDetails,
        isLoading,
        error,
        fetchAllQuestions,
        fetchQuestionById,
        // fetchAllQuestionsCorrect,
        createQuestion,
        updateQuestion,
        deleteQuestion,
        questionOptions,
        fetchRandomQuestions,
        randomQuestions,
        uploadImage,
        questionsCorrect,
        newQuestionId,
        totalPages,
        fetchMeta,
        fetchQuestionWithRightById,
    };
});
