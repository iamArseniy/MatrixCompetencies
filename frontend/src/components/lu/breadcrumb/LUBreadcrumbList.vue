<template>
    <BreadcrumbList
        :class="
            cn('text-muted-foreground flex flex-wrap items-center gap-1.5 text-sm break-words sm:gap-2.5', props.class)
        "
    >
        <slot />
    </BreadcrumbList>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { BreadcrumbList } from '@/components/ui/breadcrumb';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
