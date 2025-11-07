<template>
    <SidebarMenuSubItem
        data-slot="sidebar-menu-sub-item"
        data-sidebar="menu-sub-item"
        :class="cn('group/menu-sub-item relative', props.class)"
    >
        <slot />
    </SidebarMenuSubItem>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarMenuSubItem } from '@/components/ui/sidebar';
import { cn } from '@/lib/utils';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
