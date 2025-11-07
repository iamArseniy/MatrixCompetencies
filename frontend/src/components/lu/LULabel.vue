<template>
    <Label v-bind="forwarded">
        <slot />
    </Label>
</template>

<script setup lang="ts">
import type { LabelProps } from 'reka-ui';
import { useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { Label } from '@/components/ui/label';

const props = defineProps<LabelProps & { class?: HTMLAttributes['class'] }>();

const forwarded = useForwardProps(props);
</script>
