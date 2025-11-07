<template>
    <CommandGroup v-bind="delegatedProps" :class="props.class" :heading="props.heading">
        <slot />
    </CommandGroup>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { ListboxGroupProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { CommandGroup } from '@/components/ui/command';

const props = defineProps<ListboxGroupProps & { class?: HTMLAttributes['class']; heading?: string }>();
const delegatedProps = reactiveOmit(props, 'class');
</script>
