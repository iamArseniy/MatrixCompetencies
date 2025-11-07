import type { Competency } from '@/common/types/competency/competency';
import type { DialogRegistration } from '@/common/types/dialog';
import { useCompetencyStore } from '@/store/CompetencyStore';
import { useSkillStore } from '@/store/SkillStore';

export const competencyDialogs: Record<string, DialogRegistration> = {
    createCompetency: {
        componentPath: '/src/components/dialogs/CompetencyDialog.vue',
        description: 'Создать новую компетенцию',
        prefetch: async (context?: { item?: { id: number; name: string } }) => {
            const competencyStore = useCompetencyStore();
            const skillStore = useSkillStore();
            await Promise.all([competencyStore.fetchDialogOptions(), skillStore.fetchDialogOptions()]);
            return {
                options: {
                    competencyGroup: competencyStore.competencyGroupOptions,
                    skills: skillStore.skillOptionsForSelect,
                    groupId: context?.item?.id,
                    groupName: context?.item?.name,
                },
            };
        },
        submit: async (payload: Competency) => {
            const competencyStore = useCompetencyStore();
            await competencyStore.createCompetency(payload);
        },
    },
    createCompetencyInGroup: {
        componentPath: '/src/components/dialogs/CompetencyDialog.vue',
        description: 'Создать новую компетенцию',
        prefetch: async (context?: { item?: { id: number; name: string } }) => {
            const competencyStore = useCompetencyStore();
            await competencyStore.fetchDialogOptions();
            return {
                options: {
                    inGroup: true,
                    competencyGroup: competencyStore.competencyGroupOptions, // TODO fix skill store
                    skills: skillStore.skillOptionsForSelect,
                    groupId: context?.item?.id,
                    groupName: context?.item?.name,
                },
            };
        },
        submit: async (payload: Competency) => {
            const competencyStore = useCompetencyStore();
            await competencyStore.createCompetency(payload);
        },
    },
    editCompetency: {
        componentPath: '/src/components/dialogs/CompetencyDialog.vue',
        description: 'Редактировать компетенцию',
        prefetch: async (context?: { item: Competency }) => {
            if (!context?.item?.id) {
                throw new Error('ID компетенции отсутствует для редактирования');
            }
            const competencyStore = useCompetencyStore();
            const skillStore = useSkillStore();
            await Promise.all([
                competencyStore.fetchDialogOptions(),
                skillStore.fetchDialogOptions(),
                competencyStore.fetchCompetencyById(context.item.id),
            ]);
            return {
                selectedItem: competencyStore.currentCompetencyDetails,
                options: {
                    competencyGroup: competencyStore.competencyGroupOptions,
                    skills: skillStore.skillOptionsForSelect,
                    initialSkillOptions: skillStore.initialSkillOptionsForEdit,
                },
            };
        },
        submit: async (payload: Competency & { skills?: number[] }, context?: { item: Competency }) => {
            if (!context?.item?.id) {
                throw new Error('ID компетенции отсутствует для обновления');
            }
            const competencyStore = useCompetencyStore();
            if (!competencyStore.currentCompetencyDetails) {
                throw new Error('Не удалось получить исходные данные компетенции для обновления.');
            }
            await competencyStore.updateCompetency(
                { ...payload, id: context.item.id },
                competencyStore.currentCompetencyDetails
            );
        },
    },
};
