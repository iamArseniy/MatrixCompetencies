import type { Competency } from '@/common/types/competency/competency';
import type { DialogRegistration } from '@/common/types/dialog';
import { useQuestionsStore } from '@/store/QuestionsStore.ts';

export const questionDialogs: Record<string, DialogRegistration> = {
    createQuestion: {
        componentPath: '/src/components/dialogs/CreateQuestionDialog.vue',
        description: 'Создать вопрос',
        prefetch: (context?: { item?: { id: number; name: string } }) => {
            return {
                options: {
                    isOpenedFromPool: true,
                },
            };
        },
        submit: async (payload: Competency) => {
            const questionsStore = useQuestionsStore();
            await questionsStore.createQuestion(payload);
        },
    },
    editQuestion: {
        componentPath: '/src/components/dialogs/CreateQuestionDialog.vue',
        description: 'Редактировать вопрос',
        prefetch: (context?: { item: Competency }) => {
            return {
                selectedItem: context?.item,
                options: {
                    isOpenedFromPool: true,
                },
            };
        },
        submit: async (payload: Competency & { skills?: number[] }, context?: { item: Competency }) => {
            const questionsStore = useQuestionsStore();
            await questionsStore.updateQuestion(payload);
        },
    },
};
