<template>
    <DialogFooter :class="props.class">
        <slot />
    </DialogFooter>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { DialogFooter } from '@/components/ui/dialog';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
