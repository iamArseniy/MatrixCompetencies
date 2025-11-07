import type { DialogRegistration } from '@/common/types/dialog';
import type { Tag, TagPayload } from '@/common/types/tag';
import { useTagsStore } from '@/store/TagStore';

export const tagDialogs: Record<string, DialogRegistration> = {
    createTag: {
        componentPath: '/src/components/dialogs/TagDialog.vue',
        description: 'Создать новый тег',
        submit: async (payload: TagPayload) => {
            const tagsStore = useTagsStore();
            await tagsStore.createTag(payload);
        },
    },
    editTag: {
        componentPath: '/src/components/dialogs/TagDialog.vue',
        description: 'Редактировать тег',
        prefetch: (context?: { item: Tag }) => {
            return {
                selectedItem: context?.item,
            };
        },
        submit: async (payload: TagPayload, context?: { item: Tag }) => {
            if (!context?.item?.id) throw new Error('Tag ID is missing for update');
            const tagsStore = useTagsStore();
            await tagsStore.updateTag(context.item.id, payload);
        },
    },
};
