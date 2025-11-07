<template>
    <ScrollAreaRoot :class="cn('relative overflow-hidden', props.class)">
        <ScrollAreaViewport class="h-full w-full rounded-[inherit]">
            <slot />
        </ScrollAreaViewport>
        <ScrollAreaScrollbar
            class="flex touch-none select-none transition-colors duration-[160ms] ease-out data-[orientation=vertical]:w-2.5 data-[orientation=horizontal]:h-2.5 border-l border-l-transparent p-[1px]"
            orientation="vertical"
        >
            <ScrollAreaThumb class="relative flex-1 rounded-full bg-border" />
        </ScrollAreaScrollbar>
        <ScrollAreaScrollbar
            class="flex touch-none select-none transition-colors duration-[160ms] ease-out data-[orientation=vertical]:w-2.5 data-[orientation=horizontal]:h-2.5 border-t border-t-transparent p-[1px]"
            orientation="horizontal"
        >
            <ScrollAreaThumb class="relative flex-1 rounded-full bg-border" />
        </ScrollAreaScrollbar>
    </ScrollAreaRoot>
</template>
<script setup lang="ts">
import {
    ScrollAreaRoot,
    type ScrollAreaRootProps,
    ScrollAreaScrollbar,
    ScrollAreaThumb,
    ScrollAreaViewport,
} from 'radix-vue';

import { cn } from '@/lib/utils';

const props = defineProps<ScrollAreaRootProps & { class?: string }>();
</script>
