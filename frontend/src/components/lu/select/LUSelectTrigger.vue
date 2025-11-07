<template>
    <SelectTrigger :class="props.class" :size="props.size">
        <slot />
    </SelectTrigger>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SelectTrigger } from '@/components/ui/select';

const props = withDefaults(
    defineProps<{
        class?: HTMLAttributes['class'];
        size?: 'sm' | 'default';
    }>(),
    {
        size: 'default',
        class: undefined,
    }
);
</script>
