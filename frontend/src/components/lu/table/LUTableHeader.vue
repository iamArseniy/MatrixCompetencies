<template>
    <TableHeader :class="cn('[&_tr]:border-b', props.class)">
        <slot />
    </TableHeader>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { TableHeader } from '@/components/ui/table';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
