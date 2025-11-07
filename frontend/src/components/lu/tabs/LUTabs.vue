<template>
    <Tabs v-bind="forwarded">
        <slot />
    </Tabs>
</template>

<script setup lang="ts">
import type { TabsRootEmits, TabsRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { Tabs } from '@/components/ui/tabs';

const props = defineProps<TabsRootProps & { class?: HTMLAttributes['class'] }>();
const emits = defineEmits<TabsRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
