<template>
    <Avatar data-slot="avatar" :class="cn('relative flex size-8 shrink-0 overflow-hidden rounded-full', props.class)">
        <slot />
    </Avatar>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Avatar } from '@/components/ui/avatar';
import { cn } from '@/lib/utils';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
