import { LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';
import type { Table } from '@tanstack/vue-table';
import { h } from 'vue';

import { getMaxTextLength, truncateText } from '@/lib/utils';

export function createTooltipCellRenderer(value: unknown, table: Table<any>, className?: string) {
    if (value === null || value === undefined || typeof value === 'object') {
        return h('span', { class: className });
    }

    const textValue = String(value);
    const maxTextLength = getMaxTextLength(table.getVisibleFlatColumns().length);
    const isTooLong = textValue.length > maxTextLength;

    const textNode = h('span', { class: className }, truncateText(textValue, maxTextLength));

    if (isTooLong) {
        return h(LUTooltip, { delayDuration: 100 }, () => [
            h(LUTooltipTrigger, { asChild: true }, () => textNode),
            h(LUTooltipContent, { class: 'max-w-xs break-words border-zinc-800 bg-zinc-900 p-2 text-zinc-50' }, () =>
                h('p', textValue)
            ),
        ]);
    }

    return textNode;
}
