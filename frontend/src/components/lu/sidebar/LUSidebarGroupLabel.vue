<template>
    <SidebarGroupLabel :as="props.as" :as-child="props.asChild" :class="props.class">
        <slot />
    </SidebarGroupLabel>
</template>

<script setup lang="ts">
import type { PrimitiveProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { SidebarGroupLabel } from '@/components/ui/sidebar';

const props = defineProps<PrimitiveProps & { class?: HTMLAttributes['class'] }>();
</script>
