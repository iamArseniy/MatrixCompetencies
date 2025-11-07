<template>
    <SelectContent v-bind="{ ...props, ...$attrs }">
        <slot />
    </SelectContent>
</template>

<script setup lang="ts">
import type { SelectContentEmits, SelectContentProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { SelectContent } from '@/components/ui/select';

defineOptions({
    inheritAttrs: false,
});

const props = defineProps<SelectContentProps & { class?: HTMLAttributes['class'] }>();
defineEmits<SelectContentEmits>();
</script>
