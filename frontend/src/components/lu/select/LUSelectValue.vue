<template>
    <SelectValue :placeholder="props.placeholder">
        <slot />
    </SelectValue>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SelectValue } from '@/components/ui/select';

const props = defineProps<{
    class?: HTMLAttributes['class'];
    placeholder?: string;
}>();
</script>
