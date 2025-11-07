<template>
    <Select v-bind="forwarded">
        <slot />
    </Select>
</template>

<script setup lang="ts">
import type { SelectRootEmits, SelectRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';

import { Select } from '@/components/ui/select';

const props = defineProps<SelectRootProps>();
const emits = defineEmits<SelectRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
