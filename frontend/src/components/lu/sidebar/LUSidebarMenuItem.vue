<template>
    <SidebarMenuItem :class="props.class">
        <slot />
    </SidebarMenuItem>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarMenuItem } from '@/components/ui/sidebar';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
