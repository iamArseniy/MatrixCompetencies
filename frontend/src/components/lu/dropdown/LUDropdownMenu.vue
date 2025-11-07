<template>
    <DropdownMenu data-slot="dropdown-menu" v-bind="forwarded">
        <slot />
    </DropdownMenu>
</template>

<script setup lang="ts">
import { type DropdownMenuRootEmits, type DropdownMenuRootProps, useForwardPropsEmits } from 'reka-ui';

import { DropdownMenu } from '@/components/ui/dropdown-menu';

const props = defineProps<DropdownMenuRootProps>();
const emits = defineEmits<DropdownMenuRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
