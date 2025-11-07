<template>
    <TabsTrigger v-bind="forwardedProps" :class="props.class">
        <slot />
    </TabsTrigger>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { TabsTriggerProps } from 'reka-ui';
import { useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { TabsTrigger } from '@/components/ui/tabs';

const props = defineProps<TabsTriggerProps & { class?: HTMLAttributes['class'] }>();
const delegatedProps = reactiveOmit(props, 'class');
const forwardedProps = useForwardProps(delegatedProps);
</script>
