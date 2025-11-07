<template>
    <Badge :class="cn(badgeVariants({ variant }), props.class)" :variant="variant">
        <slot />
    </Badge>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Badge, type BadgeVariants, badgeVariants } from '@/components/ui/badge';
import { cn } from '@/lib/utils';

const props = defineProps<{
    variant?: BadgeVariants['variant'];
    class?: HTMLAttributes['class'];
}>();
</script>
