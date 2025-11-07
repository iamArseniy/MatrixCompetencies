import type { DialogRegistration } from '@/common/types/dialog';

export const commonDialogs: Record<string, DialogRegistration> = {
    confirmDelete: {
        componentPath: '/src/components/dialogs/DeleteDialog.vue',
        prefetch: (context) => ({
            deleteConfig: context?.message ?? 'Вы уверены?',
            withInputConfirmation: context?.withInputConfirmation ?? false,
        }),
        submit: async () => {},
    },
};
