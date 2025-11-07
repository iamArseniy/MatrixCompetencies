<template>
    <TableRow :class="cn('hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors', props.class)">
        <slot />
    </TableRow>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { TableRow } from '@/components/ui/table';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
