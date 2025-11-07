import type { AppendUpdateCallsArgs } from '@common/types/composables.ts';

export function appendUpdateCalls({ difference, entityId, addFn, removeFn, apiCalls }: AppendUpdateCallsArgs): void {
    difference.toAdd.forEach((itemId) => apiCalls.push(addFn(entityId, itemId)));
    difference.toRemove.forEach((itemId) => apiCalls.push(removeFn(entityId, itemId)));
}
