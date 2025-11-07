<template>
    <TabsContent v-bind="delegatedProps" :class="props.class">
        <slot />
    </TabsContent>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { TabsContentProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { TabsContent } from '@/components/ui/tabs';

const props = defineProps<TabsContentProps & { class?: HTMLAttributes['class'] }>();
const delegatedProps = reactiveOmit(props, 'class');
</script>
