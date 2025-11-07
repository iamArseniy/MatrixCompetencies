<template>
    <Table :class="cn('w-full caption-bottom text-sm', props.class)">
        <slot />
    </Table>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Table } from '@/components/ui/table';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
