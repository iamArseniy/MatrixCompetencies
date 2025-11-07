<template>
    <SidebarGroupContent :class="props.class">
        <slot />
    </SidebarGroupContent>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarGroupContent } from '@/components/ui/sidebar';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
