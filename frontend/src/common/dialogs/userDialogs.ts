import type { DialogRegistration } from '@/common/types/dialog';
import type { UserRoleDisplay } from '@/common/types/roles.enum';
import type { User, UserCreatePayload, UserUpdatePayload } from '@/common/types/user/user';
import { useUserStore } from '@/store/UserStore';

export const userDialogs: Record<string, DialogRegistration> = {
    createUser: {
        componentPath: '/src/components/dialogs/UserDialog.vue',
        description: 'Создать нового пользователя',
        prefetch: async () => {
            const userStore = useUserStore();
            await userStore.fetchDialogOptions();
            return {
                options: {
                    departments: userStore.departmentOptions,
                    onGeneratePassword: () => userStore.generatePassword(),
                },
            };
        },
        submit: async (
            payload: Omit<UserCreatePayload, 'role'> & {
                role: UserRoleDisplay;
            }
        ) => {
            const userStore = useUserStore();
            await userStore.createUser(payload);
        },
    },
    editUser: {
        componentPath: '/src/components/dialogs/UserDialog.vue',
        description: 'Редактировать пользователя',
        prefetch: async (context?: { item: User }) => {
            const userStore = useUserStore();
            await userStore.fetchDialogOptions();
            return {
                selectedItem: context?.item,
                options: {
                    departments: userStore.departmentOptions,
                },
            };
        },
        submit: async (
            payload: Omit<UserUpdatePayload, 'role'> & {
                role: UserRoleDisplay;
            },
            context?: { item: User }
        ) => {
            if (!context?.item?.id) throw new Error('User ID is missing for update');
            const userStore = useUserStore();
            await userStore.updateUser({ ...payload, id: context.item.id });
        },
    },
};
