<template>
    <PopoverTrigger v-bind="props">
        <slot />
    </PopoverTrigger>
</template>

<script setup lang="ts">
import type { PopoverTriggerProps } from 'reka-ui';

import { PopoverTrigger } from '@/components/ui/popover';

const props = defineProps<PopoverTriggerProps>();
</script>
