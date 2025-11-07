<template>
    <SidebarTrigger :class="props.class">
        <slot />
    </SidebarTrigger>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarTrigger } from '@/components/ui/sidebar';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
