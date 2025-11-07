import type { Tag, TagPayload } from '@common/types/tag/tag.ts';
import type { FetchMeta } from '@common/types/util/meta.ts';

import api from '@/api/base.ts';
import type { TagsResponse } from '@/api/requests/tagsResponse.ts';
import type { FetchMeta } from '@common/types/util/responseMeta.ts';

export default class TagsApi {
    static async getAllTags(fetchMeta: FetchMeta) {
        return api.get<TagsResponse>(`tags`, {
            params: fetchMeta,
        });
    }

    static async getAllTagsNoPagination() {
        return api.get<TagsResponse>(`tags/no-pagination`);
    }
    static async createTag(payload: TagPayload) {
        return api.post<Tag>('tags/create', payload);
    }

    static async updateTag(tagId: number, payload: TagPayload) {
        return api.put<Tag>(`tags/update/${tagId}`, payload);
    }

    static async deleteTag(tagId: number) {
        return api.delete(`tags/delete/${tagId}`);
    }
}
