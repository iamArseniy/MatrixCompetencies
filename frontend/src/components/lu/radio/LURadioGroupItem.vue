<template>
    <RadioGroupItem v-bind="forwarded" />
</template>

<script setup lang="ts">
import type { RadioGroupItemProps } from 'reka-ui';
import { useForwardProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { RadioGroupItem } from '@/components/ui/radio-group';

const props = defineProps<RadioGroupItemProps & { class?: HTMLAttributes['class'] }>();

const forwarded = useForwardProps(props);
</script>
