import type { MappableItem, SelectOption } from '@common/types/util/selectOptions';
import { type Ref, computed } from 'vue';

export function useSelectOptions<T extends MappableItem>(
    sourceArray: Ref<T[] | null | undefined>,
    labelFormatter?: (item: T) => string
): Ref<SelectOption[]> {
    return computed((): SelectOption[] => {
        const items = sourceArray.value;
        if (!Array.isArray(items)) {
            return [];
        }

        return items.reduce<SelectOption[]>((accumulator, item) => {
            if (item.id !== null && item.id !== undefined) {
                const label = labelFormatter ? labelFormatter(item) : (item.name ?? 'Без имени');
                accumulator.push({
                    value: item.id,
                    label,
                });
            }
            return accumulator;
        }, []);
    });
}
