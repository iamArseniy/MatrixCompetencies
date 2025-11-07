<template>
    <Breadcrumb :class="props.class">
        <slot />
    </Breadcrumb>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Breadcrumb } from '@/components/ui/breadcrumb';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
