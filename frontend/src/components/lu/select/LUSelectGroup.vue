<template>
    <SelectGroup :class="props.class">
        <slot />
    </SelectGroup>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { SelectGroup } from '@/components/ui/select';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
