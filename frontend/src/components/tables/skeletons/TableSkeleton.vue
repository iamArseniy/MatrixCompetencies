<template>
    <LUTableRow v-for="rowIndex in rows" :key="`skeleton-${rowIndex}`">
        <LUTableCell class="py-3" :colspan="colspan">
            <LUSkeleton :class="['h-7', skeletonWidthPattern[rowIndex % skeletonWidthPattern.length]]" />
        </LUTableCell>
    </LUTableRow>
</template>

<script setup lang="ts">
import { LUSkeleton, LUTableCell, LUTableRow } from '@lu';

withDefaults(
    defineProps<{
        rows?: number;
        colspan?: number;
    }>(),
    {
        rows: 10,
        colspan: 1,
    }
);

const skeletonWidthPattern = [
    'w-11/12',
    'w-10/12',
    'w-1/2',
    'w-3/5',
    'w-5/6',
    'w-2/5',
    'w-1/3',
    'w-2/3',
    'w-3/4',
    'w-4/5',
    'w-1/4',
    'w-1/5',
    'w-1/6',
];
</script>
