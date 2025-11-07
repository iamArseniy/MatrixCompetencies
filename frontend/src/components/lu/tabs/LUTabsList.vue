<template>
    <TabsList v-bind="delegatedProps" :class="props.class">
        <slot />
    </TabsList>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { TabsListProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { TabsList } from '@/components/ui/tabs';

const props = defineProps<TabsListProps & { class?: HTMLAttributes['class'] }>();
const delegatedProps = reactiveOmit(props, 'class');
</script>
