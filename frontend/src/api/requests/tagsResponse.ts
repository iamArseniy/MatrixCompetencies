import type { Tag } from '@common/types/tag.ts';
import type { Meta } from '@common/types/util/meta.ts';

export type TagsResponse = {
    items: Tag[];
    meta: Meta;
};
