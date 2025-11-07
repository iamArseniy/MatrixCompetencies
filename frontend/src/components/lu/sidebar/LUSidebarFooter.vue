<template>
    <SidebarFooter data-slot="sidebar-footer" data-sidebar="footer" :class="cn('flex flex-col gap-2 p-2', props.class)">
        <slot />
    </SidebarFooter>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarFooter } from '@/components/ui/sidebar';
import { cn } from '@/lib/utils';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
