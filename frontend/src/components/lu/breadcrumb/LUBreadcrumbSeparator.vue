<template>
    <BreadcrumbSeparator :class="cn('[&>svg]:size-3.5', props.class)">
        <slot>
            <ChevronRight />
        </slot>
    </BreadcrumbSeparator>
</template>

<script setup lang="ts">
import { ChevronRight } from 'lucide-vue-next';
import type { HTMLAttributes } from 'vue';

import { BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
