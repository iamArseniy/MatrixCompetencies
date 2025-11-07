<template>
    <CollapsibleContent data-slot="collapsible-content" v-bind="props">
        <slot />
    </CollapsibleContent>
</template>

<script setup lang="ts">
import { type CollapsibleContentProps } from 'reka-ui';

import { CollapsibleContent } from '@/components/ui/collapsible';

const props = defineProps<CollapsibleContentProps>();
</script>
