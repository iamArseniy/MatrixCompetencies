<template>
    <CommandList v-bind="forwarded" :class="props.class">
        <slot />
    </CommandList>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { ListboxContentProps } from 'reka-ui';
import { useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { CommandList } from '@/components/ui/command';

const props = defineProps<ListboxContentProps & { class?: HTMLAttributes['class'] }>();
const delegatedProps = reactiveOmit(props, 'class');
const forwarded = useForwardProps(delegatedProps);
</script>
