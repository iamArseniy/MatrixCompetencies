import CompetencyGroupApi from '@/api/requests/competencyGroup';
import type { CompetencyGroup } from '@/common/types/competencyGroup/competencyGroup';
import type { DialogRegistration } from '@/common/types/dialog';
import { useCompetencyGroupStore } from '@/store/CompetencyGroupStore';

export const competencyGroupDialogs: Record<string, DialogRegistration> = {
    createCompetencyGroup: {
        componentPath: '/src/components/dialogs/CompetencyGroupDialog.vue',
        description: 'Создать новую группу компетенций',
        prefetch: async (context?: { item?: { id: number; name: string } }) => {
            const competencyGroupStore = useCompetencyGroupStore();
            await competencyGroupStore.fetchDialogOptions();
            return {
                options: {
                    department: competencyGroupStore.departmentOptions,
                    departmentId: context?.item?.id,
                    departmentName: context?.item?.name,
                },
            };
        },
        submit: async (payload: CompetencyGroup) => {
            const competencyGroupStore = useCompetencyGroupStore();
            await competencyGroupStore.createGroup(payload);
        },
    },
    editCompetencyGroup: {
        componentPath: '/src/components/dialogs/CompetencyGroupDialog.vue',
        description: 'Редактировать группу компетенций',
        prefetch: async (context?: { item: CompetencyGroup }) => {
            if (!context?.item?.id) {
                throw new Error('ID группы компетенций отсутствует для редактирования');
            }
            const competencyGroupStore = useCompetencyGroupStore();
            await competencyGroupStore.fetchDialogOptions();

            const response = await CompetencyGroupApi.getById(context.item.id);
            const freshItemData = response.data;

            return {
                selectedItem: freshItemData,
                options: {
                    department: competencyGroupStore.departmentOptions,
                },
            };
        },
        submit: async (payload: any, context?: { item: CompetencyGroup }) => {
            if (!context?.item?.id) {
                throw new Error('ID группы компетенций отсутствует для обновления');
            }

            const competencyGroupStore = useCompetencyGroupStore();
            await competencyGroupStore.updateGroup({ ...payload, id: context.item.id }, context.item);
        },
    },
};
