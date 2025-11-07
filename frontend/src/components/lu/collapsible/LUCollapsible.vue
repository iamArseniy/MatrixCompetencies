<template>
    <Collapsible v-slot="{ open }" data-slot="collapsible" v-bind="forwarded">
        <slot :open="open" />
    </Collapsible>
</template>

<script setup lang="ts">
import type { CollapsibleRootEmits, CollapsibleRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';

import { Collapsible } from '@/components/ui/collapsible';

const props = defineProps<CollapsibleRootProps>();
const emits = defineEmits<CollapsibleRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
