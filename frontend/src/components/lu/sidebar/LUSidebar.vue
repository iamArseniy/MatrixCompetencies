<template>
    <Sidebar :side="props.side" :variant="props.variant" :collapsible="props.collapsible" :class="props.class">
        <slot />
    </Sidebar>
</template>

<script setup lang="ts">
import { Sidebar, type SidebarProps } from '@/components/ui/sidebar';

const props = withDefaults(defineProps<SidebarProps>(), {
    side: 'left',
    variant: 'sidebar',
    collapsible: 'offcanvas',
});
</script>
