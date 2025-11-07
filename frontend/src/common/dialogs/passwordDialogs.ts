import type { DialogRegistration } from '@/common/types/dialog';
import { useProfileStore } from '@/store/ProfileStore';

export const passwordDialogs: Record<string, DialogRegistration> = {
    changePassword: {
        componentPath: '/src/components/dialogs/ChangePasswordDialog.vue',
        description: 'Сменить пароль',
        submit: async (password: string) => {
            const profileStore = useProfileStore();
            await profileStore.updatePassword(password);
        },
    },
};
