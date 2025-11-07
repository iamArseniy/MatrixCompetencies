import type { Tag } from '@common/types/tag.ts';
import type { ResponseMeta } from '@common/types/util/responseMeta.ts';
export type TagsResponse = {
    items: Tag[];
    meta: ResponseMeta;
};
