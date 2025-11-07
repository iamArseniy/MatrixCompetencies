<template>
    <TooltipTrigger v-bind="props">
        <slot />
    </TooltipTrigger>
</template>

<script setup lang="ts">
import type { TooltipTriggerProps } from 'reka-ui';

import { TooltipTrigger } from '@/components/ui/tooltip';

const props = defineProps<TooltipTriggerProps>();
</script>
