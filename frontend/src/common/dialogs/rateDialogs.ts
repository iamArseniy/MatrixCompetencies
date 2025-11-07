import type { DialogRegistration } from '@/common/types/dialog';
import type { SkillScore } from '@/common/types/skillScore';
import useRole from '@/composables/useRole';
import { useProfileStore } from '@/store/ProfileStore';

export const rateDialogs: Record<string, DialogRegistration> = {
    rateSkill: {
        componentPath: '/src/components/dialogs/RateDialog.vue',
        description: 'Оценить навык',
        prefetch: (context?: { item: SkillScore }) => {
            return {
                selectedItem: context?.item,
            };
        },
        submit: async (score: any) => {
            console.log('in commo - ', score);
            const profileStore = useProfileStore();
            const { isUser } = useRole();
            if (isUser.value) {
                console.log('in common - if', score);
                console.log('in common - if - else ', score.id);
                await profileStore.setUserMark(score.userId, score.score.score.id, score.score.score.userScore);
            } else {
                console.log('in common - else', score);
                console.log('in common - else - else ', score.score);
                await profileStore.setLeadMark(score.userId, score.score.score.id, {
                    leadMark: score.score.score.leadScore,
                    leadMarkComment: score.score.score.comment,
                });
            }
            console.log('after commo');
        },
    },
};
