<template>
    <DialogTitle v-bind="forwardedProps" :class="props.class">
        <slot />
    </DialogTitle>
</template>

<script setup lang="ts">
import { reactiveOmit } from '@vueuse/core';
import type { DialogTitleProps } from 'reka-ui';
import { useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { DialogTitle } from '@/components/ui/dialog';

const props = defineProps<DialogTitleProps & { class?: HTMLAttributes['class'] }>();
const delegatedProps = reactiveOmit(props, 'class');
const forwardedProps = useForwardProps(delegatedProps);
</script>
