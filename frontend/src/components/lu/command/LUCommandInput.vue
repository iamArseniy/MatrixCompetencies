<template>
    <CommandInput v-bind="forwardedProps" :class="props.class" />
</template>

<script setup lang="ts">
import type { ListboxFilterProps } from 'reka-ui';
import { useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { CommandInput } from '@/components/ui/command';

const props = defineProps<ListboxFilterProps & { class?: HTMLAttributes['class'] }>();
const forwardedProps = useForwardProps(props);
</script>
