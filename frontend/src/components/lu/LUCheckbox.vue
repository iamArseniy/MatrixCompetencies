<template>
    <Checkbox v-bind="forwarded">
        <slot />
    </Checkbox>
</template>

<script setup lang="ts">
import type { CheckboxRootEmits, CheckboxRootProps } from 'reka-ui';
import { useForwardPropsEmits } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { Checkbox } from '@/components/ui/checkbox';

const props = defineProps<CheckboxRootProps & { class?: HTMLAttributes['class'] }>();
const emits = defineEmits<CheckboxRootEmits>();

const forwarded = useForwardPropsEmits(props, emits);
</script>
