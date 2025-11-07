<template>
    <CollapsibleTrigger data-slot="collapsible-trigger" v-bind="props">
        <slot />
    </CollapsibleTrigger>
</template>

<script setup lang="ts">
import { type CollapsibleTriggerProps } from 'reka-ui';

import { CollapsibleTrigger } from '@/components/ui/collapsible';

const props = defineProps<CollapsibleTriggerProps>();
</script>
