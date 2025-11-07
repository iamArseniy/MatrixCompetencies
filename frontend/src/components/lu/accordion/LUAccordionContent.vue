<template>
    <AccordionContent
        :class="cn('pt-0 pb-4', props.class)"
        data-slot="accordion-content"
        v-bind="delegatedProps"
        class="data-[state=closed]:animate-accordion-up data-[state=open]:animate-accordion-down overflow-hidden text-sm"
    >
        <slot />
    </AccordionContent>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { AccordionContentProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { AccordionContent } from '@/components/ui/accordion';
import { cn } from '@/lib/utils.ts';

const props = defineProps<AccordionContentProps & { class?: HTMLAttributes['class'] }>();

const delegatedProps = reactiveOmit(props, 'class');
</script>
