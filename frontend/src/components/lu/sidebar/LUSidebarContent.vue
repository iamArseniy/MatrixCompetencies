<template>
    <SidebarContent :class="props.class">
        <slot />
    </SidebarContent>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarContent } from '@/components/ui/sidebar';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
