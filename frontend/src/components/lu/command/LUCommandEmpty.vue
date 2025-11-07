<template>
    <CommandEmpty v-bind="delegatedProps" :class="props.class">
        <slot />
    </CommandEmpty>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { PrimitiveProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { CommandEmpty } from '@/components/ui/command';

const props = defineProps<PrimitiveProps & { class?: HTMLAttributes['class'] }>();
const delegatedProps = reactiveOmit(props, 'class');
</script>
