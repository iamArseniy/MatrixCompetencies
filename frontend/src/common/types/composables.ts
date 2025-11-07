import type { AxiosPromise } from 'axios';

export interface ArrayDifference {
    toAdd: number[];
    toRemove: number[];
}

export interface AppendUpdateCallsArgs {
    difference: ArrayDifference;
    entityId: number;
    addFn: (entityId: number, itemId: number) => AxiosPromise;
    removeFn: (entityId: number, itemId: number) => AxiosPromise;
    apiCalls: AxiosPromise[];
}

export type ItemWithId = { id: number; [key: string]: any };
