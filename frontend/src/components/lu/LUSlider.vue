<template>
    <Slider v-bind="forwarded">
        <slot />
    </Slider>
</template>

<script setup lang="ts">
import type { SliderRootEmits, SliderRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { Slider } from '@/components/ui/slider';

const props = defineProps<SliderRootProps & { class?: HTMLAttributes['class'] }>();
const emits = defineEmits<SliderRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
