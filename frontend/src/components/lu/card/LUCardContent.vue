<template>
    <CardContent :class="cn('px-6', props.class)">
        <slot />
    </CardContent>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { CardContent } from '@/components/ui/card';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
