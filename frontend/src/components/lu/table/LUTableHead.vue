<template>
    <TableHead
        :class="
            cn(
                'text-muted-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap [&:has([role=checkbox])]:pr-0 [&>[role=checkbox]]:translate-y-[2px]',
                props.class
            )
        "
    >
        <slot />
    </TableHead>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { TableHead } from '@/components/ui/table';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
