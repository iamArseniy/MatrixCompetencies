<template>
    <DropdownMenuTrigger data-slot="dropdown-menu-trigger" v-bind="forwardedProps">
        <slot />
    </DropdownMenuTrigger>
</template>

<script setup lang="ts">
import { type DropdownMenuTriggerProps, useForwardProps } from 'reka-ui';

import { DropdownMenuTrigger } from '@/components/ui/dropdown-menu';

const props = defineProps<DropdownMenuTriggerProps>();

const forwardedProps = useForwardProps(props);
</script>
