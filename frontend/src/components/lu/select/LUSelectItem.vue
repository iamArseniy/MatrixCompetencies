<template>
    <SelectItem :class="props.class" :value="props.value" :disabled="props.disabled" :text-value="props.textValue">
        <slot />
    </SelectItem>
</template>

<script setup lang="ts">
import type { SelectItemProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { SelectItem } from '@/components/ui/select';

const props = defineProps<SelectItemProps & { class?: HTMLAttributes['class'] }>();
</script>
