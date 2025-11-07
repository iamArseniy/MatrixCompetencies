<template>
    <Card :class="cn('bg-card text-card-foreground flex flex-col gap-6 rounded-xl border py-6 shadow-sm', props.class)">
        <slot />
    </Card>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { Card } from '@/components/ui/card';
import { cn } from '@/lib/utils.ts';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>
