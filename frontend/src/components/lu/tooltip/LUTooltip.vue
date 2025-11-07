<template>
    <Tooltip v-bind="forwarded">
        <slot />
    </Tooltip>
</template>

<script setup lang="ts">
import type { TooltipRootEmits, TooltipRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';

import { Tooltip } from '@/components/ui/tooltip';

const props = defineProps<TooltipRootProps>();
const emits = defineEmits<TooltipRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
