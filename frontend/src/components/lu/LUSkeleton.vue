<template>
    <Skeleton :class="['skeleton', props.class]" />
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Skeleton } from '@/components/ui/skeleton';


const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
<style>
.skeleton {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    50% {
        opacity: 0.5;
    }
}
</style>