import type { Department, DepartmentUpdatePayload } from '@/common/types/department/department';
import type { DialogRegistration } from '@/common/types/dialog';
import { useDepartmentStore } from '@/store/DepartmentStore';

export const departmentDialogs: Record<string, DialogRegistration> = {
    createDepartment: {
        componentPath: '/src/components/dialogs/DepartmentDialog.vue',
        description: 'Создать новый отдел',
        prefetch: async () => {
            const departmentStore = useDepartmentStore();
            await Promise.all([departmentStore.fetchUsersWithoutDepartment(), departmentStore.fetchDialogOptions()]);
            return {
                options: {
                    users: departmentStore.usersWithoutDepartmentOptions,
                    competencyGroups: departmentStore.competencyGroupOptions,
                },
            };
        },
        submit: async (payload: Department) => {
            const departmentStore = useDepartmentStore();
            await departmentStore.createDepartment(payload);
        },
    },
    editDepartment: {
        componentPath: '/src/components/dialogs/DepartmentDialog.vue',
        description: 'Редактировать отдел',
        prefetch: async (context?: { item: Department }) => {
            if (!context?.item) {
                throw new Error('Отсутствуют данные для редактирования отдела');
            }
            const departmentStore = useDepartmentStore();
            await Promise.all([
                departmentStore.fetchDepartmentById(context.item.id),
                departmentStore.fetchUsersWithoutDepartment(),
                departmentStore.fetchDialogOptions(),
            ]);

            return {
                selectedItem: departmentStore.currentDepartmentDetails,
                options: {
                    users: departmentStore.editDepartmentUserOptions,
                    competencyGroups: departmentStore.competencyGroupOptions,
                    initialUserOptions: departmentStore.initialUserOptionsForEdit,
                    initialCompetencyGroupOptions: departmentStore.initialCompetencyGroupOptionsForEdit,
                },
            };
        },
        submit: async (payload: Omit<DepartmentUpdatePayload, 'id'>, context?: { item: Department }) => {
            if (!context?.item?.id) {
                throw new Error('ID отдела отсутствует для обновления');
            }
            const departmentStore = useDepartmentStore();
            if (!departmentStore.currentDepartmentDetails) {
                throw new Error('Не удалось получить исходные данные отдела для обновления.');
            }
            await departmentStore.updateDepartment(
                { ...payload, id: context.item.id },
                departmentStore.currentDepartmentDetails
            );
        },
    },
};
