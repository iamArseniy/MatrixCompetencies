<template>
    <TableBody :class="cn('[&_tr:last-child]:border-0', props.class)">
        <slot />
    </TableBody>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { TableBody } from '@/components/ui/table';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
