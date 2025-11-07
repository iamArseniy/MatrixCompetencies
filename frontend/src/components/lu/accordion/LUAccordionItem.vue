<template>
    <AccordionItem
        data-slot="accordion-item"
        v-bind="forwardedProps"
        :class="cn('border-b last:border-b-0', props.class)"
    >
        <slot />
    </AccordionItem>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import { type AccordionItemProps, useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { AccordionItem } from '@/components/ui/accordion';
import { cn } from '@/lib/utils.ts';

const props = defineProps<AccordionItemProps & { class?: HTMLAttributes['class'] }>();

const delegatedProps = reactiveOmit(props, 'class');

const forwardedProps = useForwardProps(delegatedProps);
</script>
