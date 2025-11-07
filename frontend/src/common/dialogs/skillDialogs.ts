import type { DialogRegistration } from '@/common/types/dialog';
import type { Skill, SkillCreatePayload, SkillUpdatePayload } from '@/common/types/skill/skills';
import { useSkillStore } from '@/store/SkillStore';

export const skillDialogs: Record<string, DialogRegistration> = {
    createSkill: {
        componentPath: '/src/components/dialogs/AdminSkillDialog.vue',
        description: 'Создать новый навык',
        prefetch: async (context?: { item?: { id: number; name: string } }) => {
            const skillStore = useSkillStore();
            await skillStore.fetchDialogOptions();
            return {
                options: {
                    competency: skillStore.competencyOptions,
                    competencyId: context?.item?.id,
                    competencyName: context?.item?.name,
                },
            };
        },
        submit: async (payload: SkillCreatePayload) => {
            const skillStore = useSkillStore();
            await skillStore.createSkill(payload);
        },
    },
    editSkill: {
        componentPath: '/src/components/dialogs/AdminSkillDialog.vue',
        description: 'Редактировать навык',
        prefetch: async (context?: { item: Skill }) => {
            const skillStore = useSkillStore();
            await skillStore.fetchDialogOptions();
            return {
                selectedItem: context?.item,
                options: {
                    competency: skillStore.competencyOptions,
                },
            };
        },
        submit: async (payload: { exercises?: number[] } & SkillUpdatePayload, context?: { item: Skill }) => {
            if (!context?.item?.id) throw new Error('Skill ID is missing for update');
            const skillStore = useSkillStore();
            await skillStore.updateSkill(context.item.id, payload);
        },
    },
};
