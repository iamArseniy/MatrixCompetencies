<template>
    <component :is="componentType" v-bind="linkProps" :class="cn('transition-colors hover:text-foreground', props.class)">
        <slot />
    </component>
</template>

<script setup lang="ts">
import { type PrimitiveProps } from 'reka-ui';
import { type HTMLAttributes, computed } from 'vue';
import { RouterLink } from 'vue-router';

import { cn } from '@/lib/utils.ts';

const props = defineProps<PrimitiveProps & { class?: HTMLAttributes['class'], to?: string }>();

const componentType = computed(() => (props.to ? RouterLink : 'a'));

const linkProps = computed(() => {
    if (props.to) {
        return { to: props.to };
    }
    return {};
});
</script>