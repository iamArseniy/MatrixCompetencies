<template>
    <SidebarInput
        data-slot="sidebar-input"
        data-sidebar="input"
        :class="cn('bg-background h-8 w-full shadow-none', props.class)"
    >
        <slot />
    </SidebarInput>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarInput } from '@/components/ui/sidebar';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
