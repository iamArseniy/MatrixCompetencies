<template>
    <Accordion data-slot="accordion" v-bind="forwarded">
        <slot />
    </Accordion>
</template>
<script setup lang="ts">
import { type AccordionRootEmits, type AccordionRootProps, useForwardPropsEmits } from 'reka-ui';

import { Accordion } from '@/components/ui/accordion';

const props = defineProps<AccordionRootProps>();
const emits = defineEmits<AccordionRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
