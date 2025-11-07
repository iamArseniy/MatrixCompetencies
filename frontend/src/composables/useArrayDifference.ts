import type { ArrayDifference, ItemWithId } from '@common/types/composables.ts';

export function getArrayDifference(
    initialItems: ItemWithId[] | undefined,
    finalItemIds: number[] | undefined
): ArrayDifference {
    const initialIds = new Set(initialItems?.map((item) => item.id) ?? []);
    const finalIds = new Set(finalItemIds ?? []);

    const toAdd = [...finalIds].filter((id) => !initialIds.has(id));
    const toRemove = [...initialIds].filter((id) => !finalIds.has(id));

    return { toAdd, toRemove };
}
