<template>
    <div class="tags-page">
        <TableLayout
            v-model:fetch-meta="tagsStore.fetchMeta"
            :total-pages="tagsStore.totalPages"
            :data="tagsStore.allTags"
            :columns="[]"
            :layout-config="layoutConfig"
            :dialog-config="{ create: 'createTag', edit: 'editTag' }"
            :is-submitting="tagsStore.isLoading"
            @delete-submit="handleDelete"
        >
            <template #content="{ data, isLoading, onEdit, onDelete }">
                <div v-if="isLoading && data.length === 0" class="tags-grid">
                    <LUSkeleton v-for="i in 10" :key="i" class="h-[10rem] w-full rounded-lg" />
                </div>
                <div v-else-if="data.length > 0" class="tags-grid">
                    <TagCard
                        v-for="tag in data"
                        :key="tag.id"
                        :tag="tag"
                        :is-submitting="isSubmittingSingleCard && selectedTagId === tag.id"
                        @edit="onEdit"
                        @delete="onDelete"
                    />
                </div>
                <div v-else class="flex h-full items-center justify-center text-muted-foreground">
                    <p>Теги не найдены.</p>
                </div>
            </template>
        </TableLayout>
    </div>
</template>
<script setup lang="ts">
import type { LayoutConfig } from '@common/types/table/layoutConfig.ts';
import { LUSkeleton } from '@lu';
import { onMounted, ref } from 'vue';

import TagCard from '@/components/cards/TagCard.vue';
import TableLayout from '@/components/tables/TableLayout.vue';
import { useTagsStore } from '@/store/TagStore.ts';

const tagsStore = useTagsStore();
const isSubmittingSingleCard = ref(false);
const selectedTagId = ref<number | null>(null);

const layoutConfig: LayoutConfig = {
    title: 'Тэги',
    createButtonText: 'Создать тег',
    showCrumbs: true,
    showFilterButton: false,
};

onMounted(() => {
    tagsStore.reloadData();
});

const handleDelete = async (id: number) => {
    selectedTagId.value = id;
    isSubmittingSingleCard.value = true;
    await tagsStore.deleteTag(id);
    isSubmittingSingleCard.value = false;
    selectedTagId.value = null;
};
</script>
<style scoped lang="scss">
.tags-page {
    width: 100%;
    height: 100%;
}
.tags-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    padding-bottom: 1rem;
}
</style>
