<template>
    <SidebarGroup :class="props.class">
        <slot />
    </SidebarGroup>
</template>
<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarGroup } from '@/components/ui/sidebar';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
