import type { Tag, TagPayload } from '@common/types/tag.ts';
import { useFetch } from '@composables/useFetch.ts';
import useFetchMeta from '@composables/useFetchMeta.ts';
import { defineStore } from 'pinia';
import { ref } from 'vue';

import TagsApi from '@/api/requests/tags';

export const useTagsStore = defineStore('tags', () => {
    const allTags = ref<Tag[]>([]);
    const allTagsNP = ref<Tag[]>([]);

    const { isLoading, error, makeRequest } = useFetch();

    const options = {
        onUpdate: () => getAllTags(),
    };

    const { fetchMeta, totalPages, reloadData } = useFetchMeta(options);

    const getAllTags = async () => {
        const response = await makeRequest(() => TagsApi.getAllTags(fetchMeta.value));

        allTags.value = response.data.items;
        totalPages.value = response.data.meta.total_pages;
    };

    const getAllTagsNoPagination = async () => {
        const response = await makeRequest(() => TagsApi.getAllTagsNoPagination());
        allTagsNP.value = response.data.items;
    }
    const createTag = async (payload: TagPayload) => {
        await makeRequest(() => TagsApi.createTag(payload));
        await reloadData();
    };

    const updateTag = async (tagId: number, payload: TagPayload) => {
        await makeRequest(() => TagsApi.updateTag(tagId, payload));
        await reloadData();
    };

    const deleteTag = async (tagId: number) => {
        await makeRequest(() => TagsApi.deleteTag(tagId));
        await reloadData();
    };

    return {
        allTags,
        allTagsNP,
        isLoading,
        error,
        fetchMeta,
        totalPages,
        reloadData,
        getAllTags,
        getAllTagsNoPagination,
        createTag,
        updateTag,
        deleteTag,
    };
});
