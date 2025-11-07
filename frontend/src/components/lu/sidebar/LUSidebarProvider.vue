<template>
    <SidebarProvider
        :class="props.class"
        :default-open="props.defaultOpen"
        :open="props.open"
        @update:open="emits('update:open', $event)"
    >
        <slot />
    </SidebarProvider>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SidebarProvider } from '@/components/ui/sidebar';

const props = withDefaults(
    defineProps<{
        defaultOpen?: boolean;
        open?: boolean;
        class?: HTMLAttributes['class'];
    }>(),
    {
        defaultOpen: true,
        open: undefined,
    }
);

const emits = defineEmits<{
    'update:open': [open: boolean];
}>();
</script>
