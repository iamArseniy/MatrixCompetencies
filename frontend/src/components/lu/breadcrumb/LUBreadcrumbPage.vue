<template>
    <BreadcrumbPage :class="props.class">
        <slot />
    </BreadcrumbPage>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { BreadcrumbPage } from '@/components/ui/breadcrumb';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
