import type { DirectionEnum } from '@common/consts/sortDirectionEnum.ts';
import type { Ref } from 'vue';

export type Meta = {
    page: number;
    limit: number;
    total_items: number;
    total_pages: number;
};

export type FetchMeta = {
    page: number;
    limit: number;
    search: string;
    direction?: DirectionEnum;
    sort?: string;
    filter?: string;
};
// TODO add filter[name] and search[type]
// Как в типе описать filter[test] для всех случаев

export type FetchMetaOptions = {
    onUpdate: any;
    id?: Ref<number | null> | null;
    onUpdateWithId?: any;
    catchRoute?: string;
};
