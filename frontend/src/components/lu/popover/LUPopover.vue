<template>
    <Popover v-bind="forwarded">
        <slot />
    </Popover>
</template>

<script setup lang="ts">
import type { PopoverRootEmits, PopoverRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';

import { Popover } from '@/components/ui/popover';

const props = defineProps<PopoverRootProps>();
const emits = defineEmits<PopoverRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
