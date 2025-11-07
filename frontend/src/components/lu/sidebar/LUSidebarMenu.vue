<template>
    <SidebarMenu :class="props.class">
        <slot />
    </SidebarMenu>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarMenu } from '@/components/ui/sidebar';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
