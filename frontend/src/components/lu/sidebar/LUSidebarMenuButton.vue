<template>
    <SidebarMenuButton v-bind="{ ...delegatedProps, ...$attrs }">
        <slot />
    </SidebarMenuButton>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { Component } from 'vue';

import { SidebarMenuButton } from '@/components/ui/sidebar';
import type { SidebarMenuButtonProps } from '@/components/ui/sidebar/SidebarMenuButtonChild.vue';

defineOptions({
    inheritAttrs: false,
});

const props = withDefaults(
    defineProps<
        SidebarMenuButtonProps & {
            tooltip?: string | Component;
        }
    >(),
    {
        as: 'button',
        variant: 'default',
        size: 'default',
        tooltip: undefined,
    }
);

const delegatedProps = reactiveOmit(props, 'tooltip');
</script>
