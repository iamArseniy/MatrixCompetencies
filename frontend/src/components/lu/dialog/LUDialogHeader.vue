<template>
    <DialogHeader :class="props.class">
        <slot />
    </DialogHeader>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { DialogHeader } from '@/components/ui/dialog';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
