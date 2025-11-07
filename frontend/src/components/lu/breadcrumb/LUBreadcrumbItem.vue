<template>
    <BreadcrumbItem :class="cn('inline-flex items-center gap-1.5', props.class)">
        <slot />
    </BreadcrumbItem>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { BreadcrumbItem } from '@/components/ui/breadcrumb';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
