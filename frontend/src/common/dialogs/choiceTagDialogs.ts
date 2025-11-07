import type { DialogRegistration } from '@/common/types/dialog';
import { useProfileStore } from '@/store/ProfileStore';

export const choiceTagDialogs: Record<string, DialogRegistration> = {
    choiceTag: {
        componentPath: '/src/components/dialogs/ChoiceTagDialog.vue',
        description: 'Добавить тег пользователю',
        prefetch: () => {
            const profileStore = useProfileStore();
            return {
                options: {
                    availableTags: profileStore.availableTagsForSelect,
                },
            };
        },
        submit: async (tagId: number) => {
            const profileStore = useProfileStore();
            const userId = profileStore.user.id;
            if (!userId) throw new Error('User ID not found in profile store');

            await profileStore.addUserTag(userId, tagId);
        },
    },
};
