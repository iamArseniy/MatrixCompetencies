<template>
    <CommandItem v-bind="forwarded" :class="props.class">
        <slot />
    </CommandItem>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { ListboxItemEmits, ListboxItemProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { CommandItem } from '@/components/ui/command';

const props = defineProps<ListboxItemProps & { class?: HTMLAttributes['class'] }>();
const emits = defineEmits<ListboxItemEmits>();

const delegatedProps = reactiveOmit(props, 'class');
const forwarded = useForwardPropsEmits(delegatedProps, emits);
</script>
